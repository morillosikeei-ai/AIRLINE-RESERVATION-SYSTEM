/**
 * SkyWing Airlines — script.js  (Laravel API edition)
 * All data now comes from /api/* endpoints (Laravel + MySQL via XAMPP)
 * Set API_BASE to your Laravel local URL.
 */

const API_BASE = window.location.origin + '/api'; // use current origin

/* ──────────────────────────────────────────────────────────────
   Auth token helpers
────────────────────────────────────────────────────────────── */
function getToken()          { return localStorage.getItem('skywing_token'); }
function setToken(t)         { localStorage.setItem('skywing_token', t); }
function removeToken()       { localStorage.removeItem('skywing_token'); }
function getUser()           { return JSON.parse(localStorage.getItem('skywing_user') || 'null'); }
function setUser(u)          { localStorage.setItem('skywing_user', JSON.stringify(u)); }
function removeUser()        { localStorage.removeItem('skywing_user'); }

/* ──────────────────────────────────────────────────────────────
   Generic API helper
────────────────────────────────────────────────────────────── */
async function api(method, path, body = null) {
    const opts = {
        method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    };
    const token = getToken();
    if (token) opts.headers['Authorization'] = 'Bearer ' + token;
    if (body)  opts.body = JSON.stringify(body);

    const res  = await fetch(API_BASE + path, opts);
    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
        const msg = data.message || data.error || 'Request failed';
        throw new Error(msg);
    }
    return data;
}

/* ──────────────────────────────────────────────────────────────
   Notification System
────────────────────────────────────────────────────────────── */
function showNotif(type = 'info', title = 'Notification', message = '', duration = 5000) {
    const container = document.getElementById('notificationContainer');
    if (!container) return;

    // Icon mapping
    const icons = {
        'success': '✓',
        'error': '✕',
        'warning': '⚠',
        'info': 'ℹ'
    };

    // Create notification element
    const notif = document.createElement('div');
    notif.className = `notification ${type}`;
    notif.innerHTML = `
        <div class="notification-icon">${icons[type] || '•'}</div>
        <div class="notification-content">
            <div class="notification-title">${title}</div>
            ${message ? `<div class="notification-message">${message}</div>` : ''}
        </div>
        <button class="notification-close" onclick="this.parentElement.remove()">×</button>
    `;

    container.appendChild(notif);

    // Auto-remove after duration
    if (duration > 0) {
        setTimeout(() => {
            if (notif.parentElement) notif.remove();
        }, duration);
    }

    return notif;
}

// Simple wrappers for different notification types
const notify = {
    success: (title, msg = '', duration = 5000) => showNotif('success', title, msg, duration),
    error: (title, msg = '', duration = 5000) => showNotif('error', title, msg, duration),
    warning: (title, msg = '', duration = 5000) => showNotif('warning', title, msg, duration),
    info: (title, msg = '', duration = 5000) => showNotif('info', title, msg, duration),
};

/* ──────────────────────────────────────────────────────────────
   Init
────────────────────────────────────────────────────────────── */

// Get current Philippines time (UTC+8)
function getPhilippineTime() {
    const now = new Date();
    // Create a date string in Philippines timezone (UTC+8)
    const philippineTime = new Date(now.getTime() + (8 * 60 * 60 * 1000) - (now.getTimezoneOffset() * 60 * 1000));
    return philippineTime;
}

// Toggle stat details cards
function toggleStatDetails(stat) {
    const cards = ['todaysSalesCard', 'monthlySalesCard', 'totalBookingsCard', 'activeFlightsCard', 'availableSeatsCard'];
    cards.forEach(card => {
        if (card === stat + 'Card') {
            const el = document.getElementById(card);
            if (el.style.display === 'none') {
                el.style.display = 'block';
                if (stat === 'todaysSales') renderTodaysSales();
                else if (stat === 'monthlySales') renderMonthlySales();
                else if (stat === 'totalBookings') renderTotalBookings();
                else if (stat === 'activeFlights') renderActiveFlights();
                else if (stat === 'availableSeats') renderAvailableSeats();
            } else {
                el.style.display = 'none';
            }
        } else {
            document.getElementById(card).style.display = 'none';
        }
    });
}

// Render Today's Sales
async function renderTodaysSales() {
    try {
        const bookings = await api('GET', '/bookings');
        const today = new Date().toDateString();
        const todayBookings = bookings.filter(b => new Date(b.created_at).toDateString() === today && b.status === 'confirmed');
        const tbody = document.getElementById('todaysSalesBody');
        tbody.innerHTML = todayBookings.length ? todayBookings.map(b => `
            <tr>
                <td style="padding:0.75rem;">${formatPhilippineDateShort(b.created_at)}</td>
                <td style="padding:0.75rem;">${b.user?.name || 'N/A'}</td>
                <td style="padding:0.75rem;">${b.flight?.flight_number || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:right;">₱${parseFloat(b.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td style="padding:0.75rem;text-align:center;"><span style="background:#4CAF50;color:white;padding:0.25rem 0.5rem;border-radius:3px;font-size:0.85rem;">${b.status}</span></td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No sales today</td></tr>';
    } catch (err) {
        console.error('Error loading today\'s sales:', err);
    }
}

// Render Monthly Sales
async function renderMonthlySales() {
    try {
        const bookings = await api('GET', '/bookings');
        const now = new Date();
        const monthBookings = bookings.filter(b => {
            const bDate = new Date(b.created_at);
            return bDate.getMonth() === now.getMonth() && bDate.getFullYear() === now.getFullYear() && b.status === 'confirmed';
        });
        const tbody = document.getElementById('monthlySalesBody');
        tbody.innerHTML = monthBookings.length ? monthBookings.map(b => `
            <tr>
                <td style="padding:0.75rem;">${formatPhilippineDateShort(b.created_at)}</td>
                <td style="padding:0.75rem;">${b.user?.name || 'N/A'}</td>
                <td style="padding:0.75rem;">${b.flight?.flight_number || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:right;">₱${parseFloat(b.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td style="padding:0.75rem;text-align:center;"><span style="background:#4CAF50;color:white;padding:0.25rem 0.5rem;border-radius:3px;font-size:0.85rem;">${b.status}</span></td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No sales this month</td></tr>';
    } catch (err) {
        console.error('Error loading monthly sales:', err);
    }
}

// Render Total Bookings
async function renderTotalBookings() {
    try {
        const bookings = await api('GET', '/bookings');
        const tbody = document.getElementById('totalBookingsBody');
        tbody.innerHTML = bookings.length ? bookings.map(b => `
            <tr>
                <td style="padding:0.75rem;">${b.id}</td>
                <td style="padding:0.75rem;">${b.user?.name || 'N/A'}</td>
                <td style="padding:0.75rem;">${b.flight?.flight_number || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:right;">₱${parseFloat(b.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td style="padding:0.75rem;text-align:center;"><span style="background:${b.status === 'confirmed' ? '#4CAF50' : b.status === 'pending' ? '#FF9800' : '#f44336'};color:white;padding:0.25rem 0.5rem;border-radius:3px;font-size:0.85rem;">${b.status}</span></td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No bookings</td></tr>';
    } catch (err) {
        console.error('Error loading total bookings:', err);
    }
}

// Render Active Flights
async function renderActiveFlights() {
    try {
        const flights = await api('GET', '/flights');
        const activeFlights = flights.filter(f => f.status === 'active');
        const tbody = document.getElementById('activeFlightsBody');
        tbody.innerHTML = activeFlights.length ? activeFlights.map(f => `
            <tr>
                <td style="padding:0.75rem;">${f.flight_number}</td>
                <td style="padding:0.75rem;">${f.from_city} → ${f.to_city}</td>
                <td style="padding:0.75rem;">${f.departure_time}</td>
                <td style="padding:0.75rem;">${f.aircraft?.model || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:center;"><span style="background:#2196F3;color:white;padding:0.25rem 0.5rem;border-radius:3px;font-size:0.85rem;">Active</span></td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No active flights</td></tr>';
    } catch (err) {
        console.error('Error loading active flights:', err);
    }
}

// Render Available Seats
async function renderAvailableSeats() {
    try {
        const flights = await api('GET', '/flights');
        const tbody = document.getElementById('availableSeatsBody');
        tbody.innerHTML = flights.length ? flights.map(f => `
            <tr>
                <td style="padding:0.75rem;">${f.flight_number}</td>
                <td style="padding:0.75rem;">${f.from_city} → ${f.to_city}</td>
                <td style="padding:0.75rem;text-align:center;"><span style="background:#FFC107;color:#000;padding:0.25rem 0.5rem;border-radius:3px;font-weight:bold;">${f.available_seats}</span></td>
                <td style="padding:0.75rem;text-align:center;">${f.aircraft?.capacity || 'N/A'}</td>
            </tr>
        `).join('') : '<tr><td colspan="4" style="text-align:center;padding:1rem;color:#999;">No flights available</td></tr>';
    } catch (err) {
        console.error('Error loading available seats:', err);
    }
}

// Toggle stat details cards (Staff)
function toggleStaffStatDetails(stat) {
    const cards = ['todaysBookingsCard', 'pendingCard', 'confirmedCard', 'cancelledCard', 'inProgressFlightsCard'];
    cards.forEach(card => {
        if (card === stat + 'Card') {
            const el = document.getElementById(card);
            if (el.style.display === 'none') {
                el.style.display = 'block';
                if (stat === 'todaysBookings') renderStaffTodaysBookings();
                else if (stat === 'pending') renderStaffPendingBookings();
                else if (stat === 'confirmed') renderStaffConfirmedBookings();
                else if (stat === 'cancelled') renderStaffCancelledBookings();
                else if (stat === 'inProgressFlights') renderStaffInProgressFlights();
            } else {
                el.style.display = 'none';
            }
        } else {
            document.getElementById(card).style.display = 'none';
        }
    });
}

// Render Staff Today's Bookings
async function renderStaffTodaysBookings() {
    try {
        const bookings = await api('GET', '/bookings');
        const today = new Date().toDateString();
        const todayBookings = bookings.filter(b => new Date(b.created_at).toDateString() === today);
        const tbody = document.getElementById('todaysBookingsBody');
        tbody.innerHTML = todayBookings.length ? todayBookings.map(b => `
            <tr>
                <td style="padding:0.75rem;">${b.id}</td>
                <td style="padding:0.75rem;">${b.user?.name || 'N/A'}</td>
                <td style="padding:0.75rem;">${b.flight?.flight_number || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:right;">₱${parseFloat(b.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td style="padding:0.75rem;text-align:center;"><span style="background:${b.status === 'confirmed' ? '#4CAF50' : b.status === 'pending' ? '#FF9800' : '#f44336'};color:white;padding:0.25rem 0.5rem;border-radius:3px;font-size:0.85rem;">${b.status}</span></td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No bookings today</td></tr>';
    } catch (err) {
        console.error('Error loading staff today\'s bookings:', err);
    }
}

// Render Staff Pending Bookings
async function renderStaffPendingBookings() {
    try {
        const bookings = await api('GET', '/bookings');
        const pendingBookings = bookings.filter(b => b.status === 'pending');
        const tbody = document.getElementById('pendingBody');
        tbody.innerHTML = pendingBookings.length ? pendingBookings.map(b => `
            <tr>
                <td style="padding:0.75rem;">${b.id}</td>
                <td style="padding:0.75rem;">${b.user?.name || 'N/A'}</td>
                <td style="padding:0.75rem;">${b.flight?.flight_number || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:right;">₱${parseFloat(b.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td style="padding:0.75rem;">${formatPhilippineDateShort(b.created_at)}</td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No pending bookings</td></tr>';
    } catch (err) {
        console.error('Error loading staff pending bookings:', err);
    }
}

// Render Staff Confirmed Bookings
async function renderStaffConfirmedBookings() {
    try {
        const bookings = await api('GET', '/bookings');
        const confirmedBookings = bookings.filter(b => b.status === 'confirmed');
        const tbody = document.getElementById('confirmedBody');
        tbody.innerHTML = confirmedBookings.length ? confirmedBookings.map(b => `
            <tr>
                <td style="padding:0.75rem;">${b.id}</td>
                <td style="padding:0.75rem;">${b.user?.name || 'N/A'}</td>
                <td style="padding:0.75rem;">${b.flight?.flight_number || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:right;">₱${parseFloat(b.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td style="padding:0.75rem;">${formatPhilippineDateShort(b.updated_at)}</td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No confirmed bookings</td></tr>';
    } catch (err) {
        console.error('Error loading staff confirmed bookings:', err);
    }
}

// Render Staff Cancelled Bookings
async function renderStaffCancelledBookings() {
    try {
        const bookings = await api('GET', '/bookings');
        const cancelledBookings = bookings.filter(b => b.status === 'cancelled');
        const tbody = document.getElementById('cancelledBody');
        tbody.innerHTML = cancelledBookings.length ? cancelledBookings.map(b => `
            <tr>
                <td style="padding:0.75rem;">${b.id}</td>
                <td style="padding:0.75rem;">${b.user?.name || 'N/A'}</td>
                <td style="padding:0.75rem;">${b.flight?.flight_number || 'N/A'}</td>
                <td style="padding:0.75rem;text-align:right;">₱${parseFloat(b.total_price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                <td style="padding:0.75rem;">${formatPhilippineDateShort(b.updated_at)}</td>
            </tr>
        `).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No cancelled bookings</td></tr>';
    } catch (err) {
        console.error('Error loading staff cancelled bookings:', err);
    }
}

// Render Staff In Progress Flights
async function renderStaffInProgressFlights() {
    try {
        const flights = await api('GET', '/flights');
        const schedules = await api('GET', '/schedules');
        const bookings = await api('GET', '/bookings');
        
        const today = new Date().toISOString().split('T')[0];
        const todaysSchedules = schedules.filter(s => s.schedule_date === today);
        
        const tbody = document.getElementById('inProgressFlightsBody');
        tbody.innerHTML = todaysSchedules.length ? todaysSchedules.map(s => {
            const flight = flights.find(f => f.id === s.flight_id);
            const flightBookings = bookings.filter(b => b.flight_id === s.flight_id && b.status === 'confirmed');
            return `
                <tr>
                    <td style="padding:0.75rem;">${flight?.flight_number || 'N/A'}</td>
                    <td style="padding:0.75rem;">${flight?.from_city || 'N/A'} → ${flight?.to_city || 'N/A'}</td>
                    <td style="padding:0.75rem;">${s.departure_time}</td>
                    <td style="padding:0.75rem;text-align:center;">${flightBookings.length}</td>
                    <td style="padding:0.75rem;text-align:center;"><span style="background:#2196F3;color:white;padding:0.25rem 0.5rem;border-radius:3px;font-size:0.85rem;">In Progress</span></td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">No flights in progress today</td></tr>';
    } catch (err) {
        console.error('Error loading staff in progress flights:', err);
    }
}
function formatDateForInput(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

// Format datetime for datetime-local input (YYYY-MM-DDTHH:mm)
function formatDateTimeForInput(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    return `${year}-${month}-${day}T${hours}:${minutes}`;
}

// Format ISO date string to Philippines local time readable format
function formatPhilippineDateTime(isoString) {
    if (!isoString) return '—';
    try {
        const date = new Date(isoString);
        return date.toLocaleString('en-PH', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true,
            timeZone: 'Asia/Manila'
        });
    } catch (e) {
        return isoString;
    }
}

// Format ISO date string to Philippines local time (short format)
function formatPhilippineDateShort(isoString) {
    if (!isoString) return '—';
    try {
        const date = new Date(isoString);
        return date.toLocaleString('en-PH', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true,
            timeZone: 'Asia/Manila'
        });
    } catch (e) {
        return isoString;
    }
}

// Initialize minimum dates for all date inputs (disable past dates)
function initializeDateInputs() {
    const today = getPhilippineTime();
    const dateStr = formatDateForInput(today); // Format: YYYY-MM-DD
    const dateTimeStr = formatDateTimeForInput(today); // Format: YYYY-MM-DDTHH:mm
    
    // Set min attribute for date inputs
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.min = dateStr;
        // If value is in the past, set it to today
        if (input.value < dateStr) {
            input.value = dateStr;
        }
    });
    
    // Set min attribute for datetime-local inputs
    document.querySelectorAll('input[type="datetime-local"]').forEach(input => {
        input.min = dateTimeStr;
    });
}

document.addEventListener('DOMContentLoaded', function () {
    // Initialize date inputs to disable past dates
    initializeDateInputs();
    
    // Populate time dropdowns for flight management
    populateTimeDropdowns();
    
    // If user was previously logged in (page refresh), restore session
    const user = getUser();
    if (user && getToken()) {
        showDashboardFor(user);
    } else {
        displayFlights(); // load landing page flights
    }
});

/* ──────────────────────────────────────────────────────────────
   Landing page — display flights
────────────────────────────────────────────────────────────── */
async function displayFlights() {
    try {
        const flights = await api('GET', '/flights');
        const flightsList = document.getElementById('flightsList');
        if (!flightsList) return;
        flightsList.innerHTML = flights.map(f => `
            <div class="flight-card">
                <div class="flight-route-info">
                    <div>
                        <div class="detail-label">Flight</div>
                        <div class="detail-value" style="font-size:1.2rem;color:var(--primary-brown);">${f.flight_number}</div>
                    </div>
                    <div>
                        <div class="detail-label">Departure</div>
                        <div class="detail-value">${f.departure_time}</div>
                    </div>
                    <div class="flight-route">${f.from_city} → ${f.to_city}</div>
                    <div>
                        <div class="detail-label">Duration</div>
                        <div class="detail-value">${f.duration}</div>
                    </div>
                    <div>
                        <div class="detail-label">Available</div>
                        <div class="detail-value">${f.available_seats} seats</div>
                    </div>
                </div>
                <div class="flight-route-info" style="justify-content:space-between;width:100%;max-width:300px;">
                    <div>
                        <div class="detail-label">Price</div>
                        <div class="detail-value" style="color:var(--gold-accent);font-size:1.5rem;">₱${Number(f.price).toLocaleString()}</div>
                    </div>
                    <button class="btn btn-primary" style="margin:0;" onclick="openCustomerBookFromFlight(${f.id})">Book Now</button>
                </div>
            </div>
        `).join('');
    } catch (e) {
        console.error('Failed to load flights:', e.message);
    }
}

/* ──────────────────────────────────────────────────────────────
   Search (landing page)
────────────────────────────────────────────────────────────── */
function searchFlights() {
    const from = document.getElementById('fromCity').value;
    const to   = document.getElementById('toCity').value;
    const tripType = document.getElementById('tripType').value;
    const departDate = document.getElementById('departDate').value;
    const returnDate = document.getElementById('returnDate').value;
    const passengers = document.getElementById('passengers').value;
    
    notify.info('🔍 Searching Flights', `Searching ${tripType} flights from ${from} to ${to}...`);
    
    // Make API request with POST and JSON body
    api('POST', '/flights/search', {
        from,
        to,
        trip_type: tripType,
        departure_date: departDate,
        return_date: returnDate,
        passengers
    })
        .then(flights => {
            if (flights.length === 0) {
                notify.warning('No Flights Found', 'Please try different search criteria.');
            }
            displaySearchResults(flights);
            document.getElementById('flightsSection').scrollIntoView({ behavior: 'smooth' });
        })
        .catch(e => {
            notify.error('Search Failed', e.message);
            console.error('Search error:', e);
        });
}

// Toggle return date field on landing page
function toggleReturnDate() {
    const tripType = document.getElementById('tripType').value;
    const returnDateGroup = document.getElementById('returnDateGroup');
    returnDateGroup.style.display = tripType === 'round-trip' ? 'block' : 'none';
    if (tripType === 'round-trip') {
        // Set return date min to be after departure date
        const departDate = new Date(document.getElementById('departDate').value);
        departDate.setDate(departDate.getDate() + 1);
        document.getElementById('returnDate').min = formatDateForInput(departDate);
    }
}

// Toggle return date field on customer search
function toggleCustReturnDate() {
    const tripType = document.getElementById('custTripType').value;
    const returnDateGroup = document.getElementById('custReturnDateGroup');
    returnDateGroup.style.display = tripType === 'round-trip' ? 'block' : 'none';
    if (tripType === 'round-trip') {
        const departDate = new Date(document.getElementById('custDepart').value);
        departDate.setDate(departDate.getDate() + 1);
        document.getElementById('custReturn').min = formatDateForInput(departDate);
    }
}

// Toggle return date field on booking form
function toggleBookingReturnDate() {
    const tripType = document.getElementById('bookingTripType').value;
    const returnDateGroup = document.getElementById('bookingReturnDateGroup');
    returnDateGroup.style.display = tripType === 'round-trip' ? 'block' : 'none';
    if (tripType === 'round-trip') {
        const departDate = new Date(document.getElementById('bookingDepartDate').value);
        departDate.setDate(departDate.getDate() + 1);
        document.getElementById('bookingReturnDate').min = formatDateForInput(departDate);
    }
}

// Display search results
function displaySearchResults(flights) {
    const results = document.getElementById('flightsSection');
    if (!results) return;
    
    results.innerHTML = `<h2>Available Flights</h2><p class="subtitle">Found ${flights.length} matching flight${flights.length !== 1 ? 's' : ''}</p>
    <div id="flightsList">
        ${flights.length > 0 ? flights.map(f => `
            <div class="flight-card">
                <div class="flight-route-info">
                    <div>
                        <div class="detail-label">Flight</div>
                        <div class="detail-value" style="font-size:1.2rem;color:var(--primary-brown);">${f.flight_number}</div>
                    </div>
                    <div>
                        <div class="detail-label">Departure</div>
                        <div class="detail-value">${f.departure_time}</div>
                    </div>
                    <div class="flight-route">${f.from_city} → ${f.to_city}</div>
                    <div>
                        <div class="detail-label">Duration</div>
                        <div class="detail-value">${f.duration}</div>
                    </div>
                    <div>
                        <div class="detail-label">Available</div>
                        <div class="detail-value">${f.available_seats} seats</div>
                    </div>
                </div>
                <div class="flight-route-info" style="justify-content:space-between;width:100%;max-width:300px;">
                    <div>
                        <div class="detail-label">Price</div>
                        <div class="detail-value" style="color:var(--gold-accent);font-size:1.5rem;">₱${Number(f.price).toLocaleString()}</div>
                    </div>
                    <button class="btn btn-primary" style="margin:0;" onclick="openCustomerBookFromFlight(${f.id})">Book Now</button>
                </div>
            </div>
        `).join('') : '<p style="text-align:center;color:#999;">No flights match your search criteria.</p>'}
    </div>`;
}

/* ──────────────────────────────────────────────────────────────
   Modal helpers
────────────────────────────────────────────────────────────── */
function showLogin()               { document.getElementById('loginModal').classList.add('active'); }
function showRegister()            { document.getElementById('registerModal').classList.add('active'); }
function closeModal(id)            { document.getElementById(id).classList.remove('active'); }

/* ──────────────────────────────────────────────────────────────
   Auth — Login
────────────────────────────────────────────────────────────── */
async function handleLogin(event) {
    event.preventDefault();
    const email    = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;

    try {
        const res = await api('POST', '/login', { email, password });
        setToken(res.token);
        setUser(res.user);
        closeModal('loginModal');
        notify.success('✓ Login Successful', 'Welcome back to SkyWing Airlines!');
        showDashboardFor(res.user);
    } catch (e) {
        notify.error('✕ Login Failed', e.message);
    }
}

/* ──────────────────────────────────────────────────────────────
   Auth — Register
────────────────────────────────────────────────────────────── */
async function handleRegister(event) {
    event.preventDefault();
    const name = document.getElementById('registerName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const phone = document.getElementById('registerPhone').value.trim();
    const password = document.getElementById('registerPassword').value;
    const confirmPassword = document.getElementById('registerConfirmPassword').value;

    // Validate passwords match
    if (password !== confirmPassword) {
        notify.error('✕ Password Mismatch', 'Passwords do not match. Please try again.');
        return;
    }

    // Validate password length
    if (password.length < 6) {
        notify.error('✕ Password Too Short', 'Password must be at least 6 characters long.');
        return;
    }

    // Validate phone number
    if (phone.length < 7) {
        notify.error('✕ Invalid Phone', 'Please enter a valid phone number.');
        return;
    }

    try {
        await api('POST', '/register', { name, email, phone, password });
        notify.success('✓ Registration Successful', 'Please login with your credentials.');
        closeModal('registerModal');
        // Reset form
        document.getElementById('registerName').value = '';
        document.getElementById('registerEmail').value = '';
        document.getElementById('registerPhone').value = '';
        document.getElementById('registerPassword').value = '';
        document.getElementById('registerConfirmPassword').value = '';
        showLogin();
    } catch (e) {
        notify.error('✕ Registration Failed', e.message);
    }
}

/* ──────────────────────────────────────────────────────────────
   Show correct dashboard
────────────────────────────────────────────────────────────── */
function showDashboardFor(user) {
    document.getElementById('landingPage').style.display = 'none';

    if (user.role === 'admin') {
        document.getElementById('adminDashboard').classList.add('active');
        showAdminSection('dashboard');
    } else if (user.role === 'staff') {
        document.getElementById('staffDashboard').classList.add('active');
        document.querySelectorAll('#staffDashboard .sidebar .user-info div')[0].textContent = user.name;
        populateStaffFlightSelectors();
    } else {
        document.getElementById('customerDashboard').classList.add('active');
        loadProfileForm();
        showCustomerSection('dashboard');
        if (window.pendingBookingFlightId) {
            const id = window.pendingBookingFlightId; window.pendingBookingFlightId = null;
            setTimeout(() => openCustomerBookFromFlight(id), 80);
        }
    }
}

/* ──────────────────────────────────────────────────────────────
   Logout
────────────────────────────────────────────────────────────── */
async function logout() {
    try { await api('POST', '/logout'); } catch (_) {}
    removeToken(); removeUser();
    document.querySelectorAll('.dashboard-container').forEach(d => d.classList.remove('active'));
    document.getElementById('landingPage').style.display = 'flex';
    displayFlights();
}

/* ──────────────────────────────────────────────────────────────
   Navigation helpers
────────────────────────────────────────────────────────────── */
function toSectionIdSuffix(section) {
    return section.split(/[-_\s]+/).map(s => s.charAt(0).toUpperCase() + s.slice(1)).join('');
}

function showAdminSection(section) {
    document.querySelectorAll('#adminDashboard .dashboard-section').forEach(s => s.classList.add('hidden'));
    document.getElementById('admin' + toSectionIdSuffix(section) + 'Section')?.classList.remove('hidden');
    document.querySelectorAll('#adminDashboard .nav-link').forEach(l => {
        l.classList.toggle('active', (l.getAttribute('onclick') || '').includes(section));
    });
    if (section === 'dashboard')  { renderAdminReports(); renderWeeklySalesOverview(); renderRecentFlights(); }
    if (section === 'flights')    { populateAircraftSelect(); populateTimeDropdowns(); renderAdminFlights(); populateStaffFlightSelectors(); }
    if (section === 'aircraft')   renderAdminAircraft();
    if (section === 'schedules')  renderAdminSchedules();
    if (section === 'pricing')    renderAdminPricing();
    if (section === 'seats')      renderAdminSeats();
    if (section === 'staff')      renderAdminStaff();
    if (section === 'customers')  renderAdminCustomers();
    if (section === 'bookings')   renderAdminBookings();
    if (section === 'reports')    renderEnhancedSalesReports();
}

function showStaffSection(section) {
    document.querySelectorAll('#staffDashboard .dashboard-section').forEach(s => s.classList.add('hidden'));
    document.getElementById('staff' + toSectionIdSuffix(section) + 'Section')?.classList.remove('hidden');
    populateStaffFlightSelectors();
    if (section === 'manage-bookings')  renderStaffBookings();
    if (section === 'flight-schedules') renderStaffFlightSchedules();
    if (section === 'seat-assignment')  renderUnassignedList();
    if (section === 'cancellations')    renderCancellationsList();
    if (section === 'boarding')         renderBoardingList();
    if (section === 'passenger-list')   renderPassengerListForFlight();
}

function showCustomerSection(section) {
    document.querySelectorAll('#customerDashboard .dashboard-section').forEach(s => s.classList.add('hidden'));
    document.getElementById('customer' + toSectionIdSuffix(section) + 'Section')?.classList.remove('hidden');
    document.querySelectorAll('#customerDashboard .nav-link').forEach(l => {
        l.classList.toggle('active', (l.getAttribute('onclick') || '').includes(section));
    });
    if (section === 'dashboard')        renderCustomerUpcomingTrips();
    if (section === 'my-bookings')      renderCustomerBookings();
    if (section === 'e-tickets')        renderETickets();
    if (section === 'booking-history')  renderBookingHistory();
    if (section === 'profile')          loadProfileForm();
    if (section === 'payment')          { renderPendingPayments(); renderTransactionHistory(); }
    if (section === 'book') {
        // Handle pending flight bookings (guests)
        if (window.pendingBookingFlightId) {
            const flightId = window.pendingBookingFlightId;
            window.pendingBookingFlightId = null;
            openCustomerBookFromFlight(flightId);
        }
        // Note: if a flight is already selected (selectedFlight is set), show flight selection
        // The booking form will be shown after user clicks Continue
    }
}

function switchBookingTab(tab) {
    if (tab === 'active') {
        document.getElementById('activeBookingsList').classList.remove('hidden');
        document.getElementById('cancelledBookingsList').classList.add('hidden');
        document.querySelectorAll('.tab-btn').forEach((el, i) => el.classList.toggle('active', i === 0));
    } else {
        document.getElementById('activeBookingsList').classList.add('hidden');
        document.getElementById('cancelledBookingsList').classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach((el, i) => el.classList.toggle('active', i === 1));
    }
    renderBookingHistory();
}

/* ──────────────────────────────────────────────────────────────
   ── ADMIN RENDERERS ──
────────────────────────────────────────────────────────────── */

async function populateAircraftSelect() {
    try {
        const aircraft = await api('GET', '/aircraft');
        const select = document.getElementById('adminAircraft');
        if (!select) return;
        select.innerHTML = '<option value="">Select Aircraft</option>' + aircraft.map(a => 
            `<option value="${a.id}">${a.model} (${a.capacity} seats)</option>`
        ).join('');
    } catch (e) {
        console.error('Failed to load aircraft:', e.message);
    }
}

async function renderAdminFlights() {
    const tbody = document.getElementById('adminFlightsTable');
    if (!tbody) return;
    try {
        const flights = await api('GET', '/flights');
        tbody.innerHTML = flights.map(f => `
            <tr>
                <td>${f.flight_number}</td>
                <td>${f.from_city} → ${f.to_city}</td>
                <td>${f.aircraft?.model || '—'}</td>
                <td>${f.departure_time}</td>
                <td>${f.arrival_time}</td>
                <td>${f.available_seats}</td>
                <td>₱${Number(f.price).toLocaleString()}</td>
                <td>
                    <button class="action-btn btn-edit" onclick="adminEditFlight(${f.id})">Edit</button>
                </td>
            </tr>
        `).join('');
    } catch (e) { tbody.innerHTML = `<tr><td colspan="8">Error: ${e.message}</td></tr>`; }
}

function generateTimeOptions() {
    const times = [];
    for (let h = 6; h <= 23; h++) {
        for (let m = 0; m < 60; m += 30) {
            const hour = h % 12 || 12;
            const period = h < 12 ? 'AM' : 'PM';
            const time = `${String(hour).padStart(2, '0')}:${String(m).padStart(2, '0')} ${period}`;
            times.push(time);
        }
    }
    return times;
}

function populateTimeDropdowns() {
    const times = generateTimeOptions();
    const depSelect = document.getElementById('adminDeparture');
    const arrSelect = document.getElementById('adminArrival');
    
    if (depSelect) {
        depSelect.innerHTML = '<option value="">Select Time</option>' + times.map(t => `<option value="${t}">${t}</option>`).join('');
    }
    if (arrSelect) {
        arrSelect.innerHTML = '<option value="">Select Time</option>' + times.map(t => `<option value="${t}">${t}</option>`).join('');
    }
}

async function addFlight(event) {
    event.preventDefault();
    const editingId = document.getElementById('adminEditingId').value;
    const aircraftId = document.getElementById('adminAircraft').value;
    const payload = {
        flight_number:  document.getElementById('adminFlightNumber').value.trim(),
        aircraft_id:    aircraftId ? +aircraftId : null,
        from_city:      document.getElementById('adminFrom').value.trim(),
        to_city:        document.getElementById('adminTo').value.trim(),
        departure_time: document.getElementById('adminDeparture').value,
        arrival_time:   document.getElementById('adminArrival').value,
        price:          +document.getElementById('adminPrice').value,
        available_seats:+document.getElementById('adminAvailable').value,
    };
    try {
        if (editingId) {
            await api('PUT', `/flights/${editingId}`, payload);
            notify.success('✓ Flight Updated', 'Flight information has been updated successfully.');
        } else {
            await api('POST', '/flights', payload);
            notify.success('✓ Flight Added', 'New flight has been added to the system.');
        }
        resetFlightForm();
        renderAdminFlights();
        populateStaffFlightSelectors();
    } catch (e) { notify.error('✕ Error', e.message); }
}

function resetFlightForm() {
    ['adminFlightNumber','adminFrom','adminTo','adminDeparture','adminArrival','adminPrice','adminAvailable'].forEach(id => {
        const el = document.getElementById(id); if (el) el.value = '';
    });
    const aircraftSelect = document.getElementById('adminAircraft');
    if (aircraftSelect) aircraftSelect.value = '';
    document.getElementById('adminEditingId').value = '';
    const btn = document.getElementById('flightSubmitBtn');
    if (btn) btn.textContent = 'Save Flight';
    // Reset time dropdowns
    const depSelect = document.getElementById('adminDeparture');
    const arrSelect = document.getElementById('adminArrival');
    if (depSelect) depSelect.value = '';
    if (arrSelect) arrSelect.value = '';
    // show price/seats when resetting
    const pg = document.getElementById('flightPriceGroup');
    const sg = document.getElementById('flightSeatsGroup');
    if (pg) pg.style.display = '';
    if (sg) sg.style.display = '';
}

async function adminEditFlight(id) {
    try {
        const f = await api('GET', `/flights/${id}`);
        document.getElementById('adminEditingId').value     = f.id;
        document.getElementById('adminFlightNumber').value  = f.flight_number;
        document.getElementById('adminAircraft').value      = f.aircraft_id || '';
        document.getElementById('adminFrom').value          = f.from_city;
        document.getElementById('adminTo').value            = f.to_city;
        document.getElementById('adminDeparture').value     = f.departure_time;
        document.getElementById('adminArrival').value       = f.arrival_time;
        document.getElementById('adminPrice').value         = f.price;
        document.getElementById('adminAvailable').value     = f.available_seats;
        const btn = document.getElementById('flightSubmitBtn');
        if (btn) btn.textContent = 'Update Flight';
        // hide price and seats fields during update
        const pg = document.getElementById('flightPriceGroup');
        const sg = document.getElementById('flightSeatsGroup');
        if (pg) pg.style.display = 'none';
        if (sg) sg.style.display = 'none';
    } catch (e) { notify.error('✕ Error Loading Flight', e.message); }
}

async function adminEditPrice(id, currentPrice) {
    const p = prompt('New price (₱):', currentPrice);
    if (p === null) return;
    try {
        await api('PUT', `/flights/${id}`, { price: +p });
        notify.success('✓ Price Updated', `Flight price updated to ₱${Number(p).toLocaleString()}`);
        renderAdminFlights();
        renderAdminPricing();
        displayFlights();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function adminDeleteFlight(id) {
    if (!confirm('Delete this flight?')) return;
    try {
        await api('DELETE', `/flights/${id}`);
        notify.success('✓ Flight Deleted', 'Flight has been removed from the system.');
        renderAdminFlights();
        displayFlights();
        populateStaffFlightSelectors();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function applyPriceMultiplier() {
    if (!confirm('Apply 10% increase to ALL flights?')) return;
    try {
        await api('POST', '/flights/bulk-price');
        notify.success('✓ Price Increase Applied', '10% price increase applied to all flights.');
        renderAdminFlights(); renderAdminPricing(); displayFlights();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function renderAdminAircraft() {
    const tb = document.getElementById('adminAircraftTable');
    if (!tb) return;
    try {
        const list = await api('GET', '/aircraft');
        tb.innerHTML = list.map(a => `
            <tr>
                <td>${a.model}</td>
                <td>${a.capacity}</td>
                <td>
                    ${a.is_under_maintenance ? 
                        '<span style="background:#ff6b6b;color:white;padding:0.25rem 0.5rem;border-radius:4px;font-size:0.85rem;font-weight:600;">🔧 MAINTENANCE</span>' : 
                        '<span style="background:#51cf66;color:white;padding:0.25rem 0.5rem;border-radius:4px;font-size:0.85rem;font-weight:600;">✓ AVAILABLE</span>'}
                </td>
                <td>${a.maintenance_reason || '—'}</td>
                <td>
                    ${a.is_under_maintenance ? 
                        `<button class="btn" style="padding:0.35rem 0.75rem;font-size:0.85rem;" onclick="endAircraftMaintenance(${a.id})">End Maintenance</button>` : 
                        `<button class="btn" style="padding:0.35rem 0.75rem;font-size:0.85rem;" onclick="showMaintenanceForm(${a.id})">Start Maintenance</button>`}
                </td>
            </tr>
        `).join('');
        
        // Update maintenance aircraft dropdown
        const maintenanceSelect = document.getElementById('maintenanceAircraft');
        if (maintenanceSelect) {
            maintenanceSelect.innerHTML = list.filter(a => !a.is_under_maintenance).map(a => 
                `<option value="${a.id}">${a.model}</option>`
            ).join('');
        }
    } catch (e) { tb.innerHTML = `<tr><td colspan="5">Error: ${e.message}</td></tr>`; }
}

function showMaintenanceForm(aircraftId) {
    document.getElementById('maintenanceCard').style.display = 'block';
    document.getElementById('maintenanceAircraft').value = aircraftId;
    document.getElementById('maintenanceReason').focus();
}

async function startAircraftMaintenance(event) {
    event.preventDefault();
    try {
        const aircraftId = document.getElementById('maintenanceAircraft').value;
        const reason = document.getElementById('maintenanceReason').value.trim();
        const aircraft = await api('POST', `/aircraft/${aircraftId}/maintenance/start`, { reason });
        notify.success('🔧 Maintenance Started', `${aircraft.aircraft.model} is now under maintenance.`);
        document.getElementById('maintenanceCard').style.display = 'none';
        document.getElementById('maintenanceReason').value = '';
        renderAdminAircraft();
        renderAdminFlights(); // Refresh flights to hide unavailable ones
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function endAircraftMaintenance(aircraftId) {
    if (!confirm('End maintenance for this aircraft?')) return;
    try {
        const aircraft = await api('POST', `/aircraft/${aircraftId}/maintenance/end`);
        notify.success('✓ Maintenance Completed', `${aircraft.aircraft.model} is now available for flights.`);
        renderAdminAircraft();
        renderAdminFlights(); // Refresh flights to show available ones
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function addAircraft(event) {
    event.preventDefault();
    try {
        const model = document.getElementById('airModel').value.trim();
        await api('POST', '/aircraft', {
            model:    model,
            capacity: +document.getElementById('airCapacity').value,
        });
        notify.success('✓ Aircraft Added', `${model} has been added to the fleet.`);
        document.getElementById('airModel').value = '';
        document.getElementById('airCapacity').value = '';
        renderAdminAircraft();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function renderAdminSchedules() {
    const tb = document.getElementById('adminSchedulesTable');
    if (!tb) return;
    try {
        const list = await api('GET', '/schedules');
        tb.innerHTML = list.map(s => `
            <tr>
                <td><strong>${s.flight?.flight_number || '—'}</strong></td>
                <td>${s.flight ? s.flight.from_city.split('(')[0].trim() + ' → ' + s.flight.to_city.split('(')[0].trim() : '—'}</td>
                <td>${formatPhilippineDateShort(s.schedule_date)}</td>
                <td>${s.departure_time}</td>
                <td>${s.aircraft_model || '—'}</td>
            </tr>
        `).join('');
    } catch (e) { tb.innerHTML = `<tr><td colspan="5">Error: ${e.message}</td></tr>`; }
}

async function addSchedule(event) {
    event.preventDefault();
    try {
        const date = document.getElementById('scheduleDate').value;
        await api('POST', '/schedules', {
            flight_id:      +document.getElementById('scheduleFlight').value,
            schedule_date:  date,
            departure_time: document.getElementById('scheduleDepTime').value,
        });
        notify.success('✓ Schedule Added', `Flight schedule for ${date} has been created.`);
        renderAdminSchedules();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function renderAdminPricing() {
    const tb = document.getElementById('adminPricingTable');
    if (!tb) return;
    try {
        const flights = await api('GET', '/flights');
        let total = 0;
        tb.innerHTML = flights.map(f => {
            total += Number(f.price) || 0;
            return `
            <tr>
                <td>${f.flight_number} • ${f.from_city}→${f.to_city}</td>
                <td>₱${Number(f.price).toLocaleString()}</td>
            </tr>
        `;
        }).join('');
        const totalEl = document.getElementById('pricingTotal');
        if (totalEl) totalEl.textContent = `₱${total.toLocaleString()}`;
    } catch (e) { tb.innerHTML = `<tr><td colspan="2">Error: ${e.message}</td></tr>`; }
}



async function renderAdminSeats() {
    const tb = document.getElementById('adminSeatsTable');
    if (!tb) return;
    try {
        const flights = await api('GET', '/flights');
        tb.innerHTML = flights.map(f => `
            <tr>
                <td>${f.flight_number}</td>
                <td>${f.available_seats}</td>
                <td><input id="seatInput${f.id}" type="number" value="${f.available_seats}">
                    <button class="btn" onclick="updateSeats(${f.id})">Update</button></td>
            </tr>
        `).join('');
    } catch (e) { tb.innerHTML = `<tr><td colspan="3">Error: ${e.message}</td></tr>`; }
}

async function updateSeats(id) {
    const v = +document.getElementById('seatInput' + id).value;
    try {
        await api('PUT', `/flights/${id}`, { available_seats: v });
        notify.success('✓ Seats Updated', `Available seats updated to ${v}.`);
        renderAdminSeats(); displayFlights();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function renderAdminCustomers() {
    const tb = document.getElementById('adminCustomersTable');
    if (!tb) return;
    try {
        const bookings = await api('GET', '/bookings');
        // group by passenger_name
        const map = {};
        bookings.forEach(b => {
            if (!map[b.passenger_name]) map[b.passenger_name] = { name: b.passenger_name, email: b.user?.email || '—', count: 0 };
            map[b.passenger_name].count++;
        });
        tb.innerHTML = Object.values(map).map(c => `
            <tr><td>${c.name}</td><td>${c.email}</td><td>${c.count}</td></tr>
        `).join('');
    } catch (e) { tb.innerHTML = `<tr><td colspan="3">Error: ${e.message}</td></tr>`; }
}

async function renderAdminStaff() {
    const tb = document.getElementById('adminStaffTable');
    if (!tb) return;
    try {
        const staff = await api('GET', '/users/staff');
        tb.innerHTML = staff.map(s => `
            <tr>
                <td>${s.name}</td>
                <td>${s.email}</td>
                <td>${s.role}</td>
            </tr>
        `).join('');
    } catch (e) { tb.innerHTML = `<tr><td colspan="4">Error: ${e.message}</td></tr>`; }
}

async function addStaff(event) {
    event.preventDefault();
    const name = document.getElementById('staffName').value.trim();
    const email = document.getElementById('staffEmail').value.trim();
    const phone = document.getElementById('staffPhone').value.trim();
    const password = document.getElementById('staffPassword').value;
    const confirmPassword = document.getElementById('staffConfirmPassword').value;
    
    if (password !== confirmPassword) {
        notify.error('✕ Error', 'Passwords do not match.');
        return;
    }
    
    try {
        await api('POST', '/users/staff', { name, email, phone, password });
        notify.success('✓ Staff Added', `${name} has been added as staff member.`);
        document.getElementById('staffName').value = '';
        document.getElementById('staffEmail').value = '';
        document.getElementById('staffPhone').value = '';
        document.getElementById('staffPassword').value = '';
        document.getElementById('staffConfirmPassword').value = '';
        renderAdminStaff();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function deleteStaff(id) {
    if (!confirm('Remove this staff member?')) return;
    try {
        await api('DELETE', `/users/${id}`);
        notify.success('✓ Staff Removed', 'Staff member has been removed from the system.');
        renderAdminStaff();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function renderAdminBookings() {
    const tb = document.getElementById('adminBookingsTable');
    if (!tb) return;
    try {
        const bookings = await api('GET', '/bookings');
        tb.innerHTML = bookings.map(b => `
            <tr>
                <td>${b.booking_code}</td>
                <td>${b.passenger_name}</td>
                <td>${b.flight?.flight_number || '—'}</td>
                <td>${b.num_passengers}</td>
                <td>₱${Number(b.amount).toLocaleString()}</td>
                <td>${b.status}</td>
                <td>
                    <div class="actions-cell">
                        <button class="actions-dropdown-btn" onclick="toggleActionMenu(this)">Select</button>
                        <div class="actions-dropdown-menu">
                            <button class="paid"   onclick="adminRefundBooking('${b.id}'); closeActionMenu(this)">Refund</button>
                            <button class="cancel" onclick="adminCancelBooking('${b.id}'); closeActionMenu(this)">Cancel</button>
                        </div>
                    </div>
                </td>
            </tr>
        `).join('');
    } catch (e) { tb.innerHTML = `<tr><td colspan="7">Error: ${e.message}</td></tr>`; }
}

async function adminConfirmBooking(id) {
    try { await api('POST', `/bookings/${id}/confirm`); notify.success('✓ Confirmed', 'Booking has been confirmed.'); renderAdminBookings(); }
    catch (e) { notify.error('✕ Error', e.message); }
}
async function adminRefundBooking(id) {
    try { await api('POST', `/bookings/${id}/refund`); notify.success('✓ Refunded', 'Booking refund has been processed.'); renderAdminBookings(); }
    catch (e) { notify.error('✕ Error', e.message); }
}
async function adminCancelBooking(id) {
    if (!confirm('Cancel booking?')) return;
    try { await api('POST', `/bookings/${id}/cancel`); notify.success('✓ Cancelled', 'Booking has been cancelled.'); renderAdminBookings(); }
    catch (e) { notify.error('✕ Error', e.message); }
}

async function renderAdminReports() {
    const el = document.getElementById('adminReportsContent');
    if (!el) return;
    try {
        const r = await api('GET', '/reports/summary');
        el.innerHTML = `
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
                <div class="stat-card"><div class="stat-label">Total Sales</div><div class="stat-value">₱${Number(r.total_sales).toLocaleString()}</div></div>
                <div class="stat-card"><div class="stat-label">Total Bookings</div><div class="stat-value">${r.total_bookings}</div></div>
                <div class="stat-card"><div class="stat-label">Confirmed</div><div class="stat-value">${r.confirmed}</div></div>
                <div class="stat-card"><div class="stat-label">Pending</div><div class="stat-value">${r.pending}</div></div>
                <div class="stat-card"><div class="stat-label">Cancelled</div><div class="stat-value">${r.cancelled}</div></div>
            </div>
        `;
    } catch (e) { el.innerHTML = `<p>Error loading reports: ${e.message}</p>`; }
}

async function renderWeeklySalesOverview() {
    const tbody = document.getElementById('weeklySalesBody');
    if (!tbody) return;
    try {
        const bookings = await api('GET', '/bookings');
        
        // Group bookings by day of week
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const weeklySales = {};
        days.forEach(day => {
            weeklySales[day] = { sales: 0, count: 0 };
        });
        
        bookings.forEach(booking => {
            if (booking.status === 'Confirmed') {
                const bookingDate = new Date(booking.created_at);
                const dayName = days[bookingDate.getDay()];
                weeklySales[dayName].sales += Number(booking.amount);
                weeklySales[dayName].count += 1;
            }
        });
        
        // Calculate current day
        const today = new Date();
        const currentDayIndex = today.getDay();
        
        tbody.innerHTML = days.map((day, idx) => {
            const data = weeklySales[day];
            const isCurrent = idx === currentDayIndex;
            const statusColor = isCurrent ? '#27ae60' : '#e0e0e0';
            return `
                <tr style="border-bottom:1px solid #eee;${idx % 2 === 0 ? 'background:#fafafa;' : ''}">
                    <td style="padding:0.75rem;font-weight:600;color:var(--dark-brown);">${day}</td>
                    <td style="padding:0.75rem;text-align:right;color:var(--gold-accent);font-weight:600;">₱${Number(data.sales).toLocaleString()}</td>
                    <td style="padding:0.75rem;text-align:right;color:#666;">${data.count} booking${data.count !== 1 ? 's' : ''}</td>
                    <td style="padding:0.75rem;text-align:center;">
                        <span style="background:${statusColor};color:white;padding:0.25rem 0.75rem;border-radius:12px;font-size:0.85rem;font-weight:600;">
                            ${isCurrent ? 'Today' : 'Past'}
                        </span>
                    </td>
                </tr>
            `;
        }).join('');
    } catch (e) { tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;color:red;padding:1rem;">Error: ${e.message}</td></tr>`; }
}

async function renderRecentFlights() {
    const el = document.getElementById('recentFlightsList');
    if (!el) return;
    try {
        const flights = await api('GET', '/flights');
        
        if (!flights || flights.length === 0) {
            el.innerHTML = '<p style="text-align:center;color:#999;padding:1rem;">No flights available.</p>';
            return;
        }
        
        // Show only first 5 flights
        const recentFlights = flights.slice(0, 5);
        
        el.innerHTML = recentFlights.map((f, idx) => `
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr 0.5fr;gap:1rem;padding:1rem;border-bottom:1px solid #eee;align-items:center;${idx % 2 === 0 ? 'background:#fafafa;' : ''}">
                <div>
                    <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;">Flight</div>
                    <div style="font-size:1rem;font-weight:700;color:var(--dark-brown);">${f.flight_number}</div>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;">Route</div>
                    <div style="font-size:0.95rem;color:var(--dark-brown);">${f.from_city.split('(')[0].trim()} → ${f.to_city.split('(')[0].trim()}</div>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;\">Aircraft</div>
                    <div style="font-size:0.95rem;color:var(--dark-brown);">${f.aircraft?.model || '—'}</div>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;\">Seats Available</div>
                    <div style="font-size:1rem;font-weight:600;color:var(--gold-accent);">${f.available_seats}</div>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;\">Price</div>
                    <div style="font-size:0.95rem;color:#666;font-weight:600;">₱${Number(f.price).toLocaleString()}</div>
                </div>
            </div>
        `).join('');
    } catch (e) { el.innerHTML = `<p style="text-align:center;color:red;padding:1rem;">Error: ${e.message}</p>`; }
}

async function renderEnhancedSalesReports() {
    try {
        const bookings = await api('GET', '/bookings');
        const flights = await api('GET', '/flights');
        const transactions = await api('GET', '/transactions');
        
        // 1. Summary Statistics
        const summaryEl = document.getElementById('adminReportsContent');
        let totalRevenue = 0;
        let confirmedCount = 0;
        let pendingCount = 0;
        let cancelledCount = 0;
        
        bookings.forEach(b => {
            if (b.status === 'Confirmed') { totalRevenue += Number(b.amount); confirmedCount++; }
            else if (b.status && b.status.startsWith('Pending')) pendingCount++;
            else if (b.status === 'Cancelled') cancelledCount++;
        });
        
        summaryEl.innerHTML = `
            <div class="stat-card"><div class="stat-label">Total Revenue</div><div class="stat-value">₱${Number(totalRevenue).toLocaleString()}</div></div>
            <div class="stat-card"><div class="stat-label">Confirmed Bookings</div><div class="stat-value">${confirmedCount}</div></div>
            <div class="stat-card"><div class="stat-label">Pending Bookings</div><div class="stat-value">${pendingCount}</div></div>
            <div class="stat-card"><div class="stat-label">Cancelled Bookings</div><div class="stat-value">${cancelledCount}</div></div>
        `;
        
        // 2. Revenue by Payment Method
        const paymentMethodTable = document.getElementById('paymentMethodTable');
        const paymentMethods = {};
        bookings.forEach(b => {
            if (b.status === 'Confirmed') {
                const method = b.payment_method || 'Not Specified';
                if (!paymentMethods[method]) paymentMethods[method] = { amount: 0, count: 0 };
                paymentMethods[method].amount += Number(b.amount);
                paymentMethods[method].count++;
            }
        });
        
        const methodEntries = Object.entries(paymentMethods).sort((a, b) => b[1].amount - a[1].amount);
        const totalByMethod = methodEntries.reduce((sum, [, data]) => sum + data.amount, 0);
        
        paymentMethodTable.innerHTML = methodEntries.map(([ method, data], idx) => `
            <tr style="border-bottom:1px solid #eee;${idx % 2 === 0 ? 'background:#fafafa;' : ''}">
                <td style="padding:0.75rem;font-weight:600;color:var(--dark-brown);">${method}</td>
                <td style="padding:0.75rem;text-align:right;color:var(--gold-accent);font-weight:600;">₱${Number(data.amount).toLocaleString()}</td>
                <td style="padding:0.75rem;text-align:center;color:#666;">${data.count}</td>
                <td style="padding:0.75rem;text-align:right;color:#666;font-weight:600;">${((data.amount/totalByMethod)*100).toFixed(1)}%</td>
            </tr>
        `).join('') || '<tr><td colspan="4" style="text-align:center;padding:1rem;">No payment data available</td></tr>';
        
        // 3. Booking Status Summary
        const statusEl = document.getElementById('bookingStatusSummary');
        const statuses = { 'Confirmed': confirmedCount, 'Pending': pendingCount, 'Cancelled': cancelledCount };
        statusEl.innerHTML = Object.entries(statuses).map(([status, count]) => {
            const colors = { 'Confirmed': '#27ae60', 'Pending': '#f39c12', 'Cancelled': '#e74c3c' };
            return `
                <div style="background:${colors[status]};color:white;padding:1.5rem;border-radius:8px;text-align:center;">
                    <div style="font-size:2rem;font-weight:700;margin-bottom:0.5rem;">${count}</div>
                    <div style="font-weight:600;">${status}</div>
                </div>
            `;
        }).join('');
        
        // 4. Top 5 Flights by Revenue
        const topFlightsTable = document.getElementById('topFlightsTable');
        const flightRevenue = {};
        bookings.forEach(b => {
            if (b.status === 'Confirmed' && b.flight_id) {
                if (!flightRevenue[b.flight_id]) flightRevenue[b.flight_id] = { revenue: 0, count: 0, flight: null };
                flightRevenue[b.flight_id].revenue += Number(b.amount);
                flightRevenue[b.flight_id].count++;
            }
        });
        
        flights.forEach(f => {
            if (flightRevenue[f.id]) flightRevenue[f.id].flight = f;
        });
        
        const topFlights = Object.values(flightRevenue)
            .filter(d => d.flight)
            .sort((a, b) => b.revenue - a.revenue)
            .slice(0, 5);
        
        topFlightsTable.innerHTML = topFlights.length > 0 
            ? topFlights.map((data, idx) => `
                <tr style="border-bottom:1px solid #eee;${idx % 2 === 0 ? 'background:#fafafa;' : ''}">
                    <td style="padding:0.75rem;font-weight:600;color:var(--dark-brown);">${data.flight.flight_number}</td>
                    <td style="padding:0.75rem;color:#666;">${data.flight.from_city.split('(')[0].trim()} → ${data.flight.to_city.split('(')[0].trim()}</td>
                    <td style="padding:0.75rem;text-align:right;color:var(--gold-accent);font-weight:600;">₱${Number(data.revenue).toLocaleString()}</td>
                    <td style="padding:0.75rem;text-align:center;color:#666;">${data.count}</td>
                </tr>
            `).join('')
            : '<tr><td colspan="4" style="text-align:center;padding:1rem;color:#999;">No bookings data</td></tr>';
        
        // 5. Customer Statistics
        const custStatsEl = document.getElementById('customerStatsContent');
        const totalCustomers = new Set(bookings.map(b => b.user_id || b.booking_code)).size;
        const avgBookingValue = confirmedCount > 0 ? totalRevenue / confirmedCount : 0;
        const repeatCustomers = bookings.filter((b, idx, arr) => arr.findIndex(x => x.user_id === b.user_id) !== idx).length;
        
        custStatsEl.innerHTML = `
            <div style="background:linear-gradient(135deg,#b8860b,#daa520);color:white;padding:1.5rem;border-radius:8px;">
                <div style="font-size:0.85rem;opacity:0.9;margin-bottom:0.5rem;text-transform:uppercase;font-weight:600;">Total Customers</div>
                <div style="font-size:2rem;font-weight:700;">${totalCustomers}</div>
            </div>
            <div style="background:linear-gradient(135deg,#27ae60,#2ecc71);color:white;padding:1.5rem;border-radius:8px;">
                <div style="font-size:0.85rem;opacity:0.9;margin-bottom:0.5rem;text-transform:uppercase;font-weight:600;">Avg Booking Value</div>
                <div style="font-size:2rem;font-weight:700;">₱${Number(avgBookingValue).toLocaleString()}</div>
            </div>
            <div style="background:linear-gradient(135deg,#3498db,#2980b9);color:white;padding:1.5rem;border-radius:8px;">
                <div style="font-size:0.85rem;opacity:0.9;margin-bottom:0.5rem;text-transform:uppercase;font-weight:600;">Total Bookings</div>
                <div style="font-size:2rem;font-weight:700;">${bookings.length}</div>
            </div>
        `;
        
    } catch (e) {
        console.error('Error rendering reports:', e.message);
        notify.error('✕ Error', 'Failed to load sales reports: ' + e.message);
    }
}

/* ──────────────────────────────────────────────────────────────
   ── STAFF RENDERERS ──
────────────────────────────────────────────────────────────── */

async function populateStaffFlightSelectors() {
    try {
        const flights = await api('GET', '/flights');
        const html = flights.map(f =>
            `<option value="${f.id}">${f.flight_number} • ${f.from_city} → ${f.to_city} • ₱${Number(f.price).toLocaleString()} • ${f.available_seats} seats</option>`
        ).join('');
        ['staffCreateFlight','checkInFlight','passengerListFlight','scheduleFlight','boardingFlight'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.innerHTML = html;
        });
    } catch (e) { console.error('Could not load flight selectors', e); }
}

async function staffCreateBooking(event) {
    event.preventDefault();
    const payload = {
        flight_id:       +document.getElementById('staffCreateFlight').value,
        passenger_name:  document.getElementById('staffPassengerName').value.trim(),
        num_passengers:  +document.getElementById('staffPassengers').value,
        seat_preference: document.getElementById('staffSeatPref').value,
        payment_method:  document.getElementById('staffPaymentMethod').value,
    };
    try {
        const booking = await api('POST', '/bookings', payload);
        const assignNow = document.getElementById('staffAssignNow').value === 'yes';
        if (assignNow && payload.payment_method !== 'Pay on Arrival') {
            await api('POST', `/bookings/${booking.id}/assign-seats`);
        }
        notify.success('✓ Booking Created', `Booking ${booking.booking_code} has been created.`);
        renderStaffBookings();
        populateStaffFlightSelectors();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function renderStaffBookings() {
    const tbody = document.querySelector('#staffBookingsTable tbody');
    if (!tbody) return;
    try {
        const bookings = await api('GET', '/bookings');
        tbody.innerHTML = bookings.map(b => {
            // Determine which actions are available
            const hasSeats = b.assigned_seats && b.assigned_seats.length > 0;
            const isConfirmed = b.status.includes('Confirmed') || b.status === 'Checked-in';
            const isPending = b.status.includes('Pending');
            
            // Action buttons: only show when logical
            let actionButtons = '';
            
            // Assign Seats: only if confirmed but no seats assigned yet (rare edge case)
            if (isConfirmed && !hasSeats) {
                actionButtons += '<button class="assign" onclick="staffAssignSeats(\'' + b.id + '\'); closeActionMenu(this)">Assign Seats</button>';
            }
            
            // Mark Paid: only for pending payments
            if (isPending && !isConfirmed) {
                actionButtons += '<button class="paid" onclick="staffMarkPaid(\'' + b.id + '\'); closeActionMenu(this)">Mark Paid</button>';
            }
            
            // Check-in: only for confirmed bookings that aren't already checked in
            if (isConfirmed && b.status !== 'Checked-in') {
                actionButtons += '<button class="checkin" onclick="staffCheckInBooking(\'' + b.id + '\'); closeActionMenu(this)">Check-in</button>';
            }
            
            // Cancel: available for non-cancelled bookings
            if (b.status !== 'Cancelled' && b.status !== 'Refunded') {
                actionButtons += '<button class="cancel" onclick="cancelBookingById(\'' + b.id + '\'); closeActionMenu(this)">Cancel</button>';
            }
            
            return `
                <tr>
                    <td>${b.booking_code}</td>
                    <td>${b.passenger_name}</td>
                    <td>${b.flight?.flight_number} (${b.flight?.from_city} → ${b.flight?.to_city})</td>
                    <td>${b.num_passengers}</td>
                    <td>₱${Number(b.amount).toLocaleString()}</td>
                    <td>${b.status}${hasSeats ? ' • Seats: ' + b.assigned_seats.join(', ') : ''}${b.payment_method ? ' • ' + b.payment_method : ''}</td>
                    <td>
                        <div class="actions-cell">
                            <button class="actions-dropdown-btn" onclick="toggleActionMenu(this)">select</button>
                            <div class="actions-dropdown-menu">
                                ${actionButtons || '<span style="padding:0.5rem;color:#999;">No actions</span>'}
                            </div>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    } catch (e) { tbody.innerHTML = `<tr><td colspan="7">Error: ${e.message}</td></tr>`; }
}

async function staffAssignSeats(id) {
    try { const b = await api('POST', `/bookings/${id}/assign-seats`); notify.success('✓ Seats Assigned', `Seats assigned: ${b.assigned_seats.join(', ')}`); renderStaffBookings(); }
    catch (e) { notify.error('✕ Error', e.message); }
}
async function staffMarkPaid(id) {
    try { await api('POST', `/bookings/${id}/mark-paid`); notify.success('✓ Payment Recorded', 'Payment has been recorded successfully.'); renderStaffBookings(); }
    catch (e) { notify.error('✕ Error', e.message); }
}
async function staffCheckInBooking(id) {
    try { await api('POST', `/bookings/${id}/checkin`); notify.success('✓ Checked In', 'Passenger has been checked in.'); renderStaffBookings(); }
    catch (e) { notify.error('✕ Error', e.message); }
}
async function staffCheckInById() {
    const id = document.getElementById('checkInBookingId').value.trim();
    if (!id) return notify.warning('⚠ Missing Input', 'Please enter a Booking ID');
    staffCheckInBooking(id);
}

async function renderStaffFlightSchedules() {
    const tb = document.getElementById('staffFlightSchedulesTable');
    if (!tb) return;
    try {
        const list = await api('GET', '/schedules');
        tb.innerHTML = list.map((s, idx) => `
            <tr style="border-bottom:1px solid #eee;${idx % 2 === 0 ? 'background:#fafafa;' : ''}">
                <td style="padding:.75rem;">SCH${String(s.id).padStart(3,'0')}</td>
                <td style="padding:.75rem;font-weight:600;color:var(--dark-brown);">${s.flight?.flight_number || '—'}</td>
                <td style="padding:.75rem;">${s.flight ? s.flight.from_city.split('(')[0].trim() + ' → ' + s.flight.to_city.split('(')[0].trim() : '—'}</td>
                <td style="padding:.75rem;">${formatPhilippineDateShort(s.schedule_date)}</td>
                <td style="padding:.75rem;color:#666;">${s.departure_time}</td>
                <td style="padding:.75rem;">${s.aircraft_model || '—'}</td>
                <td style="padding:.75rem;text-align:center;">
                    <button class="action-btn btn-view" onclick="notify.info('📅 Schedule', 'Schedule: ${formatPhilippineDateShort(s.schedule_date)}'); event.preventDefault();">View</button>
                </td>
            </tr>
        `).join('');
    } catch (e) { tb.innerHTML = `<tr><td colspan="7">Error: ${e.message}</td></tr>`; }
}

async function renderUnassignedList() {
    const out = document.getElementById('unassignedList');
    if (!out) return;
    try {
        // Get all necessary data
        const [flights, bookings] = await Promise.all([
            api('GET', '/flights'),
            api('GET', '/bookings')
        ]);

        if (!flights.length) {
            out.innerHTML = '<p style="color:#666;padding:2rem;text-align:center;">No flights available.</p>';
            return;
        }

        out.innerHTML = `
            <div style="margin-bottom:2rem;">
                <h3 style="color:var(--dark-brown);margin-bottom:1rem;">💺 Seat Overview</h3>
                <p style="color:#666;margin-bottom:1.5rem;">View seat assignments across all flights (automatic assignment)</p>
            </div>

            <div style="margin-bottom:2rem;">
                <select id="flightSeatViewSelect" onchange="renderFlightSeatView()" style="padding:0.75rem;border:1px solid #ddd;border-radius:4px;width:100%;max-width:400px;font-size:1rem;">
                    <option value="">Select a flight to view seat map...</option>
                    ${flights.map(f => `
                        <option value="${f.id}">${f.flight_number} • ${f.from_city} → ${f.to_city}</option>
                    `).join('')}
                </select>
            </div>

            <div id="flightSeatContainer" style="display:none;">
                <div id="flightSeatInfo" style="background:#f0f8ff;border-radius:8px;padding:1rem;margin-bottom:1.5rem;border-left:4px solid #3498db;"></div>

                <div style="background:#fff;border-radius:12px;padding:2rem;margin-bottom:2rem;border:2px solid #e0e0e0;">
                    <h4 style="color:var(--dark-brown);margin-top:0;text-align:center;margin-bottom:2rem;">✈️ Aircraft Seat Map</h4>

                    <!-- Seat Map Grid -->
                    <div id="flightSeatMapGrid" style="display:grid;grid-template-columns:repeat(6,1fr);gap:0.5rem;max-width:600px;margin:0 auto;">
                        <!-- Seats will be dynamically inserted here -->
                    </div>

                    <!-- Legend -->
                    <div style="display:flex;justify-content:center;gap:2rem;margin-top:2.5rem;padding-top:1.5rem;border-top:2px solid #e0e0e0;">
                        <div style="display:flex;align-items:center;gap:0.75rem;">
                            <div style="width:22px;height:22px;background:#27ae60;border-radius:6px;border:2px solid #1e8449;"></div>
                            <span style="font-size:0.95rem;color:#333;font-weight:500;">Available</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:0.75rem;">
                            <div style="width:22px;height:22px;background:#e74c3c;border-radius:6px;border:2px solid #c0392b;"></div>
                            <span style="font-size:0.95rem;color:#333;font-weight:500;">Assigned</span>
                        </div>
                    </div>
                </div>

                <!-- Booking Details -->
                <div style="background:#fff;border-radius:12px;padding:1.5rem;border:2px solid #e0e0e0;">
                    <h4 style="color:var(--dark-brown);margin-top:0;">Booking Details</h4>
                    <div id="flightBookingsList"></div>
                </div>
            </div>

            <div style="background:#e8f5e9;border-radius:12px;padding:1.5rem;margin-top:2rem;border-left:4px solid #27ae60;">
                <h4 style="color:#27ae60;margin-top:0;">✓ Automatic Seat Assignment</h4>
                <ul style="color:#666;margin:0.75rem 0;padding-left:1.5rem;line-height:1.6;">
                    <li>Seats are assigned automatically when customers complete payment</li>
                    <li>Pay on Arrival bookings get seats immediately upon booking</li>
                    <li>Card/GCash/PayMaya bookings get seats upon successful payment</li>
                </ul>
            </div>
        `;
    } catch (e) {
        console.error('Seat overview error:', e);
        out.innerHTML = '<p style="color:#e74c3c;padding:2rem;text-align:center;">Error loading seat overview.</p>';
    }
}

async function renderFlightSeatView() {
    const flightSelect = document.getElementById('flightSeatViewSelect');
    const container = document.getElementById('flightSeatContainer');
    
    if (!flightSelect.value) {
        container.style.display = 'none';
        return;
    }

    try {
        const [flights, bookings] = await Promise.all([
            api('GET', '/flights'),
            api('GET', '/bookings')
        ]);

        const flight = flights.find(f => f.id == flightSelect.value);
        if (!flight) return;

        const flightBookings = bookings.filter(b =>
            b.flight_id === flight.id &&
            b.status !== 'Cancelled'
        );

        // Get taken seats and their booking info (handles JSON string or array)
        const seatMap = new Map();
        flightBookings.forEach(booking => {
            if (booking.assigned_seats) {
                const seats = typeof booking.assigned_seats === 'string'
                    ? JSON.parse(booking.assigned_seats)
                    : booking.assigned_seats;
                if (Array.isArray(seats)) {
                    seats.forEach(seat => {
                        seatMap.set(seat, booking);
                    });
                }
            }
        });

        // Show flight info
        container.style.display = 'block';
        const takenSeatsCount = seatMap.size;
        const availableSeatsCount = flight.available_seats;
        const occupancyRate = Math.round((takenSeatsCount / (takenSeatsCount + availableSeatsCount)) * 100) || 0;

        document.getElementById('flightSeatInfo').innerHTML = `
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <strong style="font-size:1.3rem;color:#1976d2;">${flight.flight_number}</strong>
                    <span style="margin-left:1.5rem;color:#666;font-size:1.05rem;">${flight.from_city} → ${flight.to_city}</span>
                </div>
                <div style="text-align:right;">
                    <div style="display:flex;gap:2rem;">
                        <div>
                            <div style="font-weight:bold;font-size:1.2rem;color:#27ae60;">${availableSeatsCount}</div>
                            <div style="color:#666;font-size:0.9rem;">Available</div>
                        </div>
                        <div>
                            <div style="font-weight:bold;font-size:1.2rem;color:#e74c3c;">${takenSeatsCount}</div>
                            <div style="color:#666;font-size:0.9rem;">Assigned</div>
                        </div>
                        <div>
                            <div style="font-weight:bold;font-size:1.2rem;color:#f39c12;">${occupancyRate}%</div>
                            <div style="color:#666;font-size:0.9rem;">Occupancy</div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Generate read-only seat map
        const seatGrid = document.getElementById('flightSeatMapGrid');
        seatGrid.innerHTML = '';

        for (let row = 1; row <= 5; row++) {
            for (let col = 1; col <= 6; col++) {
                const seatNumber = `${row}${String.fromCharCode(64 + col)}`;
                const isTaken = seatMap.has(seatNumber);
                const seatColor = isTaken ? '#e74c3c' : '#27ae60';
                const borderColor = isTaken ? '#c0392b' : '#1e8449';

                const title = isTaken ? `Assigned to ${seatMap.get(seatNumber).booking_code}` : 'Available';

                seatGrid.innerHTML += `
                    <div style="width:40px;height:40px;border-radius:6px;border:2px solid ${borderColor};background:${seatColor};color:white;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:bold;title:'${title}';cursor:default;transition:transform 0.2s;">
                        ${seatNumber}
                    </div>
                `;
            }

            // Add spacing after 3rd column (aisle)
            if (row < 5) {
                const seats = seatGrid.querySelectorAll('div');
                const aisleIndex = row * 6 - 3;
                if (seats[aisleIndex - 1]) {
                    seats[aisleIndex - 1].insertAdjacentHTML('afterend', '<div style="width:20px;"></div>');
                }
            }
        }

        // Show booking details
        const bookingsList = document.getElementById('flightBookingsList');
        if (flightBookings.length === 0) {
            bookingsList.innerHTML = '<p style="color:#999;padding:1rem;">No bookings for this flight.</p>';
        } else {
            const confirmedBookings = flightBookings.filter(b => b.assigned_seats && b.assigned_seats.length > 0);
            bookingsList.innerHTML = `
                <div style="max-height:300px;overflow-y:auto;">
                    ${confirmedBookings.map((b, idx) => `
                        <div style="padding:0.75rem;border-bottom:1px solid #eee;${idx === confirmedBookings.length - 1 ? 'border-bottom:none;' : ''}">
                            <strong style="color:var(--dark-brown);">${b.booking_code}</strong>
                            <div style="color:#666;font-size:0.9rem;">
                                ${b.passenger_name} • ${b.num_passengers} pax • ${b.status}
                            </div>
                            <div style="color:#999;font-size:0.85rem;margin-top:0.25rem;">
                                Seats: <span style="background:#e3f2fd;padding:0.2rem 0.4rem;border-radius:3px;color:#1976d2;font-weight:500;">${b.assigned_seats.join(', ')}</span>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;
        }

    } catch (e) {
        console.error('Error rendering seat view:', e);
    }
}

async function autoAssignAll() {
    // This is disabled since seats are assigned automatically by the system
    notify.info('ℹ Auto-Assign Info', 'Seats are assigned automatically when customers:\n\n• Complete payment (Card/GCash/PayMaya)\n• Select "Pay on Arrival" at booking\n\nNo manual intervention needed!');
}

async function renderCancellationsList() {
    const out = document.getElementById('cancellationsList');
    if (!out) return;
    try {
        const all = await api('GET', '/bookings');
        const list = all.filter(b => b.status && b.status.includes('Pending'));
        if (!list.length) { out.innerHTML = '<p>No cancellable bookings.</p>'; return; }
        out.innerHTML = list.map(b =>
            `<div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;">
                ${b.booking_code} • ${b.passenger_name} • ${b.flight?.flight_number} • ${b.status}
            </div>`
        ).join('');
    } catch (e) { out.innerHTML = '<p>Error loading.</p>'; }
}

async function renderCheckInList() {
    const sel = document.getElementById('checkInFlight');
    const out = document.getElementById('checkInResults');
    if (!sel || !out) return;
    try {
        const all = await api('GET', '/bookings');
        const list = all.filter(b => b.flight_id == sel.value && b.status && b.status !== 'Cancelled');
        if (!list.length) { out.innerHTML = '<p>No bookings for this flight.</p>'; return; }
        out.innerHTML = list.map(b =>
            `<div>${b.booking_code} • ${b.passenger_name} • ${b.num_passengers} • ${b.status}
             <button class="btn" onclick="staffCheckInBooking('${b.id}')">Check-in</button></div>`
        ).join('');
    } catch (e) { out.innerHTML = '<p>Error loading.</p>'; }
}

async function renderPassengerListForFlight() {
    const sel = document.getElementById('passengerListFlight');
    const out = document.getElementById('passengerListResults');
    if (!sel || !out) return;
    try {
        const all = await api('GET', '/bookings');
        const list = all.filter(b => b.flight_id == sel.value && b.status !== 'Cancelled');
        if (!list.length) { 
            out.innerHTML = '<p style="padding:1rem;color:#666;">No passengers for this flight.</p>'; 
            return; 
        }
        out.innerHTML = `
            <table style="width:100%;border-collapse:collapse;margin-top:1rem;">
                <thead>
                    <tr style="background:#3E2723;border-bottom:2px solid var(--gold-accent);">
                        <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Booking ID</th>
                        <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Passenger Name</th>
                        <th style="padding:0.75rem;text-align:center;color:white;font-weight:600;">Passengers</th>
                        <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Status</th>
                        <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Seats</th>
                    </tr>
                </thead>
                <tbody>
                    ${list.map((b, idx) => `
                        <tr style="border-bottom:1px solid #eee;${idx%2===0?'background:#fafafa;':''}">
                            <td style="padding:0.75rem;"><strong>${b.booking_code}</strong></td>
                            <td style="padding:0.75rem;">${b.passenger_name}</td>
                            <td style="padding:0.75rem;text-align:center;">${b.num_passengers}</td>
                            <td style="padding:0.75rem;"><span style="background:#3E2723;color:white;padding:0.25rem 0.65rem;border-radius:4px;font-size:0.85rem;">${b.status}</span></td>
                            <td style="padding:0.75rem;">${b.assigned_seats ? b.assigned_seats.join(', ') : '—'}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    } catch (e) { out.innerHTML = '<p style="color:#e74c3c;">Error loading passengers.</p>'; }
}

async function staffBoardPassengerById() {
    const bookingId = document.getElementById('boardingBookingId').value.trim();
    if (!bookingId) return notify.warning('⚠ Missing Input', 'Please enter a Booking ID');
    try {
        // First fetch all bookings to find the one with this code
        const bookings = await api('GET', '/bookings');
        const booking = bookings.find(b => b.booking_code.toLowerCase() === bookingId.toLowerCase());
        if (!booking) return notify.error('✕ Not Found', 'Booking not found');
        if (booking.status === 'Checked-in') return notify.warning('⚠ Already Boarded', 'Passenger already checked in');
        
        // Check in the booking
        await api('POST', `/bookings/${booking.id}/checkin`);
        notify.success('✓ Passenger Boarded', `${booking.passenger_name} has been successfully boarded!`);
        
        // Clear the input and refresh the list
        document.getElementById('boardingBookingId').value = '';
        renderBoardingList();
    } catch (e) { 
        notify.error('✕ Error', e.message); 
    }
}

async function renderBoardingList() {
    const out = document.getElementById('boardingResults');
    if (!out) return;
    try {
        const bookings = await api('GET', '/bookings');
        // Filter for confirmed bookings (ready to board) vs checked-in
        const readyToBoard = bookings.filter(b => b.status === 'Confirmed');
        const checkedIn = bookings.filter(b => b.status === 'Checked-in');
        
        if (readyToBoard.length === 0 && checkedIn.length === 0) {
            out.innerHTML = '<p style="padding:1rem;color:#666;">No flight data available.</p>';
            return;
        }
        
        out.innerHTML = `
            <div style="margin-top:1.5rem;">
                <h4 style="color:var(--dark-brown);margin-bottom:1rem;">Ready to Board (${readyToBoard.length})</h4>
                ${readyToBoard.length === 0 
                    ? '<p style="color:#999;">No passengers waiting to board.</p>'
                    : `<table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:#d4a574;border-bottom:2px solid var(--gold-accent);">
                                <th style="padding:0.75rem;text-align:left;color:#333;font-weight:600;">Booking ID</th>
                                <th style="padding:0.75rem;text-align:left;color:#333;font-weight:600;">Passenger</th>
                                <th style="padding:0.75rem;text-align:center;color:#333;font-weight:600;">Passengers</th>
                                <th style="padding:0.75rem;text-align:left;color:#333;font-weight:600;">Flight</th>
                                <th style="padding:0.75rem;text-align:center;color:#333;font-weight:600;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${readyToBoard.map((b, idx) => `
                                <tr style="border-bottom:1px solid #eee;${idx%2===0?'background:#fafafa;':''}">
                                    <td style="padding:0.75rem;"><strong>${b.booking_code}</strong></td>
                                    <td style="padding:0.75rem;">${b.passenger_name}</td>
                                    <td style="padding:0.75rem;text-align:center;">${b.num_passengers}</td>
                                    <td style="padding:0.75rem;">${b.flight?.flight_number} (${b.flight?.from_city} → ${b.flight?.to_city})</td>
                                    <td style="padding:0.75rem;text-align:center;">
                                        <button class="btn btn-primary" style="padding:0.4rem 0.8rem;" onclick="(async () => {
                                            try {
                                                await api('POST', '/bookings/${b.id}/checkin');
                                                notify.success('✓ Boarded', 'Passenger has been boarded!');
                                                renderBoardingList();
                                            } catch (e) { notify.error('✕ Error', e.message); }
                                        })()">Board</button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>`
                }
            </div>
            
            <div style="margin-top:2rem;">
                <h4 style="color:var(--dark-brown);margin-bottom:1rem;">Already Boarded (${checkedIn.length})</h4>
                ${checkedIn.length === 0 
                    ? '<p style="color:#999;">No passengers have boarded yet.</p>'
                    : `<table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:#27ae60;border-bottom:2px solid var(--gold-accent);">
                                <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Booking ID</th>
                                <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Passenger</th>
                                <th style="padding:0.75rem;text-align:center;color:white;font-weight:600;">Passengers</th>
                                <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Flight</th>
                                <th style="padding:0.75rem;text-align:left;color:white;font-weight:600;">Boarded At</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${checkedIn.map((b, idx) => {
                                const boardTime = formatPhilippineDateTime(b.checked_in_at);
                                return `
                                <tr style="border-bottom:1px solid #eee;${idx%2===0?'background:#f0f0f0;':''}">
                                    <td style="padding:0.75rem;"><strong>${b.booking_code}</strong></td>
                                    <td style="padding:0.75rem;">${b.passenger_name}</td>
                                    <td style="padding:0.75rem;text-align:center;">${b.num_passengers}</td>
                                    <td style="padding:0.75rem;">${b.flight?.flight_number} (${b.flight?.from_city} → ${b.flight?.to_city})</td>
                                    <td style="padding:0.75rem;">${boardTime}</td>
                                </tr>
                            `}).join('')}
                        </tbody>
                    </table>`
                }
            </div>
        `;
    } catch (e) { 
        out.innerHTML = '<p style="color:#e74c3c;">Error loading boarding list: ' + e.message + '</p>'; 
    }
}

/* ──────────────────────────────────────────────────────────────
   ── CUSTOMER RENDERERS ──
────────────────────────────────────────────────────────────── */

async function renderCustomerUpcomingTrips() {
    const container = document.querySelector('#customerDashboardSection .content-card');
    if (!container) return;
    try {
        const bookings = await api('GET', '/bookings/my');
        const upcoming = bookings.filter(b => b.status === 'Confirmed');
        if (!upcoming.length) {
            container.innerHTML = `<h3>Your Upcoming Trips</h3><p>No upcoming trips. Search and book a flight!</p>`;
            return;
        }
        container.innerHTML = `<h3>Your Upcoming Trips</h3>` + upcoming.map(b => `
            <div class="flight-card">
                <div class="flight-route-info">
                    <div class="flight-route">${b.flight?.from_city} → ${b.flight?.to_city}</div>
                    <div class="detail-value">${b.num_passengers} Passenger(s)</div>
                </div>
                <div class="flight-price">${b.status}</div>
            </div>
        `).join('');
    } catch (e) { if (container) container.innerHTML = `<h3>Upcoming Trips</h3><p>Unable to load.</p>`; }
}

async function searchCustomerFlights() {
    const from       = document.getElementById('custFrom').value;
    const to         = document.getElementById('custTo').value;
    const tripType   = document.getElementById('custTripType').value;
    const depart     = document.getElementById('custDepart').value;
    const returnDate = document.getElementById('custReturn').value;
    const passengers = document.getElementById('custPassengers').value;
    const out        = document.getElementById('customerSearchResults');
    try {
        const results = await api('POST', '/flights/search', { 
            from, to, 
            trip_type: tripType,
            departure_date: depart,
            return_date: returnDate,
            passengers 
        });
        if (!results.length) { out.innerHTML = '<p>No flights found.</p>'; return; }
        out.innerHTML = results.map(f => `
            <div class="flight-card">
                <div class="flight-route-info">
                    <div class="flight-route">${f.from_city} → ${f.to_city}</div>
                    <div class="detail-value">${f.duration} • ${f.departure_time} • ₱${Number(f.price).toLocaleString()}</div>
                    <div class="detail-value">Available: ${f.available_seats} seats</div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <button class="btn btn-primary" onclick="openCustomerBookFromFlight(${f.id})">Book</button>
                </div>
            </div>
        `).join('');
    } catch (e) { out.innerHTML = `<p>Error: ${e.message}</p>`; }
}

let selectedFlight = null;
let selectedReturnFlight = null;
let selectedFareBundle = 'standard';

async function openCustomerBookFromFlight(flightId) {
    try {
        // Fetch flight details
        selectedFlight = await api('GET', `/flights/${flightId}`);
        
        // Capture trip type from search form
        let tripType = 'one-way';
        const landingTripType = document.getElementById('tripType');
        const custTripType = document.getElementById('custTripType');
        
        if (landingTripType && landingTripType.value) {
            tripType = landingTripType.value;
        } else if (custTripType && custTripType.value) {
            tripType = custTripType.value;
        }
        
        // Set trip type in booking form
        document.getElementById('bookingTripType').value = tripType;
        
        // For authenticated users in dashboard
        if (document.getElementById('customerDashboard').classList.contains('active')) {
            showFlightSelectionPage();
            showCustomerSection('book');
            return;
        }
        
        // For guest users (not logged in)
        // Show customer dashboard in booking mode
        document.getElementById('landingPage').style.display = 'none';
        document.getElementById('customerDashboard').classList.add('active');
        
        // Show flight selection page
        showFlightSelectionPage();
        document.getElementById('customer' + toSectionIdSuffix('book') + 'Section').classList.remove('hidden');
        
    } catch (e) { 
        notify.error('✕ Error', `Flight not found: ${e.message}`); 
    }
}

function showFlightSelectionPage() {
    // Hide booking form, show flight selection
    document.getElementById('flightSelectionCard').style.display = 'block';
    document.getElementById('bookingFormCard').style.display = 'none';
    
    // Populate outbound flight
    document.getElementById('outboundFrom').textContent = selectedFlight.from_city;
    document.getElementById('outboundDept').textContent = selectedFlight.departure_time;
    document.getElementById('outboundArr').textContent = selectedFlight.arrival_time;
    document.getElementById('outboundDur').textContent = selectedFlight.duration;
    document.getElementById('outboundDate').textContent = new Date().toLocaleDateString('en-PH');
    
    // Check if round-trip
    const tripType = document.getElementById('bookingTripType')?.value || 'one-way';
    const returnFlightSection = document.getElementById('returnFlightSection');
    if (tripType === 'round-trip' && selectedReturnFlight) {
        returnFlightSection.style.display = 'block';
        document.getElementById('returnFrom').textContent = selectedReturnFlight.from_city;
        document.getElementById('returnDept').textContent = selectedReturnFlight.departure_time;
        document.getElementById('returnArr').textContent = selectedReturnFlight.arrival_time;
        document.getElementById('returnDur').textContent = selectedReturnFlight.duration;
        document.getElementById('returnDate').textContent = new Date().toLocaleDateString('en-PH');
    } else {
        returnFlightSection.style.display = 'none';
    }
    
    // Set default bundle selection style
    selectFareBundle('standard');
}

function selectFareBundle(bundleType) {
    selectedFareBundle = bundleType;
    
    // Update prices based on bundle
    const basePrice = selectedFlight.price || 2990;
    const isRoundTrip = document.getElementById('bookingTripType')?.value === 'round-trip';
    const multiplier = isRoundTrip ? 2 : 1;
    
    let basicPrice = basePrice * multiplier;
    let standardPrice = (basePrice + 1000) * multiplier;
    let premiumPrice = (basePrice + 3000) * multiplier;
    
    document.getElementById('basicPrice').textContent = '₱' + basicPrice.toLocaleString('en-PH', {minimumFractionDigits: 0});
    document.getElementById('standardPrice').textContent = '₱' + standardPrice.toLocaleString('en-PH', {minimumFractionDigits: 0});
    document.getElementById('premiumPrice').textContent = '₱' + premiumPrice.toLocaleString('en-PH', {minimumFractionDigits: 0});
    
    // Update bundle selection styling
    const bundles = document.querySelectorAll('.fare-bundle');
    bundles.forEach(bundle => {
        bundle.style.border = '2px solid #ddd';
        bundle.style.transform = 'scale(1)';
        bundle.style.boxShadow = 'none';
    });
    
    // Highlight selected bundle
    const selectedBundle = document.querySelector(`.fare-bundle:nth-child(${bundleType === 'basic' ? 1 : bundleType === 'standard' ? 2 : 3})`);
    if (selectedBundle) {
        selectedBundle.style.border = '3px solid var(--gold-accent)';
        selectedBundle.style.transform = 'scale(1.02)';
        selectedBundle.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
    }
    
    // Store selected bundle
    document.getElementById('selectedFareBundle').value = bundleType;
}

function goBackToSearch() {
    document.getElementById('flightSelectionCard').style.display = 'none';
    showCustomerSection('search');
}

function proceedToBookingForm() {
    // Show booking form, hide flight selection
    document.getElementById('flightSelectionCard').style.display = 'none';
    document.getElementById('bookingFormCard').style.display = 'block';
    
    // Pre-fill user info if logged in
    const user = getUser();
    if (user && user.name) {
        const nameParts = user.name.split(' ');
        document.getElementById('bookingGuestFirstName').value = nameParts[0] || '';
        document.getElementById('bookingGuestLastName').value = nameParts.slice(1).join(' ') || '';
    }
    
    // Set flight info display with bundle info
    if (selectedFlight) {
        const bundleName = selectedFareBundle.charAt(0).toUpperCase() + selectedFareBundle.slice(1);
        const bundlePrice = getBundlePrice(selectedFlight.price);
        
        document.getElementById('bookFlightSummary').innerHTML = 
            `${selectedFlight.flight_number} • ${selectedFlight.from_city} → ${selectedFlight.to_city}`;
        
        document.getElementById('bookBundleSummary').innerHTML = 
            `<strong>SkyWing ${bundleName}</strong> Bundle - ₱${bundlePrice.toLocaleString('en-PH')} per person`;
        
        document.getElementById('bookingFlightId').value = selectedFlight.id;
        document.getElementById('selectedFareBundle').value = selectedFareBundle;
    }
    
    // Initialize contact method toggle
    setupContactMethodToggle();
    
    // Populate day dropdowns on load
    try {
        populateDaysByMonth(document.getElementById('depMonth'), document.getElementById('depDay'));
    } catch (e) {
        console.log('Date dropdowns not yet available');
    }
    
    // Scroll to form
    setTimeout(() => {
        document.getElementById('bookingFormCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
    
    updateBookingPrice();
}

// Helper to get bundle price
function getBundlePrice(basePrice) {
    let price = basePrice;
    if (selectedFareBundle === 'standard') {
        price += 1000;
    } else if (selectedFareBundle === 'premium') {
        price += 3000;
    }
    return price;
}

function updateBookingPrice() {
    if (!selectedFlight) return;
    
    const passengers = parseInt(document.getElementById('bookingPassengers').value) || 1;
    const tripType = document.getElementById('bookingTripType').value;
    
    // Get base price
    let basePrice = selectedFlight.price || 2990;
    
    // Add bundle surcharge
    let bundlePrice = basePrice;
    if (selectedFareBundle === 'standard') {
        bundlePrice = basePrice + 1000;
    } else if (selectedFareBundle === 'premium') {
        bundlePrice = basePrice + 3000;
    }
    
    // Calculate total
    let total = bundlePrice * passengers;
    
    // Double the price for round-trip
    if (tripType === 'round-trip') {
        total = total * 2;
    }
    
    const priceDisplay = document.getElementById('bookingTotalPrice');
    if (priceDisplay) {
        priceDisplay.textContent = '₱' + Number(total).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
}

// Populate days in month/year dropdown
function populateDaysByMonth(monthSelect, daySelect) {
    const month = monthSelect.value;
    const year = daySelect.closest('div').parentElement.querySelector('[id*="Year"]').value;
    const daysInMonth = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    
    if (month && year) {
        // Check for leap year
        const y = parseInt(year);
        if ((y % 4 === 0 && y % 100 !== 0) || (y % 400 === 0)) {
            daysInMonth[1] = 29;
        }
        
        const days = daysInMonth[parseInt(month) - 1] || 31;
        const currentValue = daySelect.value;
        daySelect.innerHTML = '<option value="">Day</option>';
        for (let i = 1; i <= days; i++) {
            const opt = document.createElement('option');
            opt.value = String(i).padStart(2, '0');
            opt.textContent = i;
            daySelect.appendChild(opt);
        }
        daySelect.value = currentValue;
    }
}

// Update departure date from dropdowns
function updateDepartureDate() {
    const month = document.getElementById('depMonth').value;
    const day = document.getElementById('depDay').value;
    const year = document.getElementById('depYear').value;
    
    if (month && day && year) {
        const dateStr = `${year}-${month}-${day}`;
        // You can use this for validation if needed
    }
    
    // Auto-populate days when month/year changes
    populateDaysByMonth(document.getElementById('depMonth'), document.getElementById('depDay'));
}

// Update return date from dropdowns
function updateReturnDate() {
    const month = document.getElementById('retMonth').value;
    const day = document.getElementById('retDay').value;
    const year = document.getElementById('retYear').value;
    
    if (month && day && year) {
        const dateStr = `${year}-${month}-${day}`;
        // You can use this for validation if needed
    }
    
    // Auto-populate days when month/year changes
    populateDaysByMonth(document.getElementById('retMonth'), document.getElementById('retDay'));
}

// Handle contact method toggle (email vs phone)
function setupContactMethodToggle() {
    const radioButtons = document.querySelectorAll('input[name="contactMethod"]');
    const emailFields = document.getElementById('emailContactFields');
    const phoneFields = document.getElementById('phoneContactFields');
    
    if (!radioButtons.length) return;
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', (e) => {
            if (e.target.value === 'email') {
                emailFields.style.display = 'block';
                phoneFields.style.display = 'none';
                document.getElementById('bookingGuestEmail').required = true;
                document.getElementById('bookingGuestPhone').required = false;
            } else {
                emailFields.style.display = 'none';
                phoneFields.style.display = 'block';
                document.getElementById('bookingGuestEmail').required = false;
                document.getElementById('bookingGuestPhone').required = true;
            }
        });
    });
}

async function bookCustomerTicket(event) {
    event.preventDefault();
    const flightIdFromField = (document.getElementById('bookingFlightId') || {}).value;
    const flightIdToUse = flightIdFromField ? +flightIdFromField : (selectedFlight ? selectedFlight.id : null);
    if (!flightIdToUse) return notify.warning('⚠ No Flight Selected', 'Please select a flight first.');
    
    // Check privacy agreement
    const privacyAgree = document.getElementById('privacyAgree');
    if (!privacyAgree || !privacyAgree.checked) {
        return notify.error('⚠ Agreement Required', 'Please read and agree to our Privacy Policy, Terms, and Disclaimer.');
    }
    
    // Get passenger name from first/last name fields
    const firstName = document.getElementById('bookingGuestFirstName').value.trim();
    const lastName = document.getElementById('bookingGuestLastName').value.trim();
    const passengerName = `${firstName} ${lastName}`.trim();
    
    if (!firstName || !lastName) {
        return notify.error('⚠ Name Required', 'Please provide your first and last name.');
    }
    
    // Build departure date from dropdowns
    const depMonth = document.getElementById('depMonth').value;
    const depDay = document.getElementById('depDay').value;
    const depYear = document.getElementById('depYear').value;
    const departDate = (depMonth && depDay && depYear) ? `${depYear}-${depMonth}-${depDay}` : null;
    
    if (!departDate) {
        return notify.error('⚠ Date Required', 'Please select a departure date.');
    }
    
    // Build return date if round-trip
    let returnDate = null;
    const tripType = document.getElementById('bookingTripType').value;
    if (tripType === 'round-trip') {
        const retMonth = document.getElementById('retMonth').value;
        const retDay = document.getElementById('retDay').value;
        const retYear = document.getElementById('retYear').value;
        returnDate = (retMonth && retDay && retYear) ? `${retYear}-${retMonth}-${retDay}` : null;
        
        if (!returnDate) {
            return notify.error('⚠ Return Date Required', 'Please select a return date for round-trip.');
        }
    }
    
    // Get contact method and validate
    const contactMethod = document.querySelector('input[name="contactMethod"]:checked')?.value || 'email';
    let guestEmail = null;
    let guestPhone = null;
    
    if (contactMethod === 'email') {
        guestEmail = document.getElementById('bookingGuestEmail').value.trim();
        const guestEmailConfirm = document.getElementById('bookingGuestEmailConfirm').value.trim();
        
        if (!guestEmail || !guestEmailConfirm) {
            return notify.error('⚠ Email Required', 'Please provide and confirm your email address.');
        }
        
        if (guestEmail !== guestEmailConfirm) {
            return notify.error('⚠ Email Mismatch', 'Your email and confirmation email do not match.');
        }
        
        // Basic email validation
        if (!guestEmail.includes('@')) {
            return notify.error('⚠ Invalid Email', 'Please enter a valid email address.');
        }
    } else {
        guestPhone = document.getElementById('bookingGuestPhone').value.trim();
        const guestPhoneConfirm = document.getElementById('bookingGuestPhoneConfirm').value.trim();
        
        if (!guestPhone || !guestPhoneConfirm) {
            return notify.error('⚠ Phone Required', 'Please provide and confirm your phone number.');
        }
        
        if (guestPhone !== guestPhoneConfirm) {
            return notify.error('⚠ Phone Mismatch', 'Your phone and confirmation phone number do not match.');
        }
    }
    
    // Store booking data for summary
    window.bookingData = {
        flight_id: flightIdToUse,
        passenger_name: passengerName,
        num_passengers: 1,
        seat_preference: document.getElementById('seatPref').value,
        payment_method: document.getElementById('bookingPaymentMethod').value,
        trip_type: tripType,
        departure_date: departDate,
        return_date: returnDate,
        guest_email: guestEmail,
        guest_phone: guestPhone,
        selected_fare_bundle: selectedFareBundle || 'standard'
    };
    
    // Show booking summary
    showBookingSummary();
}

function getDateFromDropdowns(monthId, dayId, yearId) {
    const month = document.getElementById(monthId).value;
    const day = document.getElementById(dayId).value;
    const year = document.getElementById(yearId).value;
    
    if (!month || !day || !year) return null;
    
    const date = new Date(year, parseInt(month) - 1, day);
    return date.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
}

function showBookingSummary() {
    // Hide booking form, show summary
    document.getElementById('bookingFormCard').style.display = 'none';
    document.getElementById('bookingSummaryCard').style.display = 'block';
    
    if (!selectedFlight) return;
    
    const tripType = document.getElementById('bookingTripType').value;
    const basePrice = selectedFlight.price || 2990;
    
    // Calculate bundle price
    let bundlePrice = basePrice;
    if (selectedFareBundle === 'standard') {
        bundlePrice = basePrice + 1000;
    } else if (selectedFareBundle === 'premium') {
        bundlePrice = basePrice + 3000;
    }
    
    // Single passenger for now
    const passengers = 1;
    const bundleSurcharge = bundlePrice - basePrice;
    
    // Calculate subtotal
    let subtotal = bundlePrice * passengers;
    
    // For round-trip, double it
    let totalPrice = subtotal;
    if (tripType === 'round-trip') {
        totalPrice = subtotal * 2;
    }
    
    // Calculate tax (assumed 12% VAT + misc fees)
    const taxPercent = 0.12;
    const taxAmount = totalPrice * taxPercent;
    const grandTotal = totalPrice + taxAmount;
    
    // Populate outbound flight
    document.getElementById('summaryOutboundDept').textContent = selectedFlight.departure_time;
    document.getElementById('summaryOutboundArr').textContent = selectedFlight.arrival_time;
    document.getElementById('summaryOutboundDur').textContent = selectedFlight.duration;
    document.getElementById('summaryOutboundDate').textContent = getDateFromDropdowns('depMonth', 'depDay', 'depYear');
    document.getElementById('summaryPassengerName').textContent = document.getElementById('bookingGuestFirstName').value + ' ' + document.getElementById('bookingGuestLastName').value;
    document.getElementById('summaryOutboundPrice').textContent = '₱' + bundlePrice.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    
    // Handle return flight if round-trip
    const returnSection = document.getElementById('summaryReturnFlightSection');
    if (tripType === 'round-trip') {
        returnSection.style.display = 'block';
        document.getElementById('summaryReturnDate').textContent = getDateFromDropdowns('retMonth', 'retDay', 'retYear');
        document.getElementById('summaryReturnPrice').textContent = '₱' + bundlePrice.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    } else {
        returnSection.style.display = 'none';
    }
    
    // Cost breakdown
    document.getElementById('summaryPassengers').textContent = passengers;
    document.getElementById('summarySubtotal1').textContent = '₱ ' + bundlePrice.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    
    const bundleSurchargeText = bundleSurcharge > 0 ? '+ ₱ ' + bundleSurcharge.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}) : '₱ 0.00';
    document.getElementById('summaryBundleSurcharge').textContent = bundleSurchargeText;
    
    document.getElementById('summaryFlightsSubtotal').textContent = '₱ ' + totalPrice.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('summaryTotalAmount').textContent = '₱ ' + grandTotal.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    
    // Scroll to summary
    setTimeout(() => {
        document.getElementById('bookingSummaryCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
}

function goBackToGuestDetails() {
    document.getElementById('bookingSummaryCard').style.display = 'none';
    document.getElementById('bookingFormCard').style.display = 'block';
    
    setTimeout(() => {
        document.getElementById('bookingFormCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
}

// Copy GCash number to clipboard
function copyGCashNumber() {
    const gcashNumber = document.getElementById('gcashNumber').textContent;
    navigator.clipboard.writeText(gcashNumber).then(() => {
        notify.success('✓ Copied!', `GCash number ${gcashNumber} copied to clipboard.`);
    }).catch(err => {
        console.error('Failed to copy:', err);
    });
}

async function proceedToPayment() {
    // Check summary terms agreement
    const summaryTermsAgree = document.getElementById('summaryTermsAgree');
    if (!summaryTermsAgree || !summaryTermsAgree.checked) {
        return notify.error('⚠ Agreement Required', 'Please read and accept the Conditions of Carriage to proceed.');
    }
    
    // Submit booking with stored data
    if (!window.bookingData) {
        return notify.error('⚠ Error', 'Booking data is missing. Please start over.');
    }
    
    // Set payment method to GCash
    window.bookingData.payment_method = 'GCash';
    
    try {
        const booking = await api('POST', '/bookings', window.bookingData);
        notify.success('✓ Booking Created!', `Booking code: ${booking.booking_code}`);
        
        // Calculate total amount for confirmation
        const basePrice = selectedFlight?.price || 2990;
        let bundlePrice = basePrice;
        if (selectedFareBundle === 'standard') {
            bundlePrice = basePrice + 1000;
        } else if (selectedFareBundle === 'premium') {
            bundlePrice = basePrice + 3000;
        }
        const tripType = document.getElementById('bookingTripType').value;
        let subtotal = bundlePrice;
        if (tripType === 'round-trip') {
            subtotal = subtotal * 2;
        }
        const taxAmount = subtotal * 0.12;
        const totalAmount = subtotal + taxAmount;
        
        // Show GCash payment confirmation
        const confirmationMessage = `
✓ BOOKING CONFIRMED!

📌 BOOKING CODE: ${booking.booking_code}

💰 AMOUNT DUE: ₱${totalAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}

📱 PAYMENT INSTRUCTIONS:
1. Open your GCash app
2. Send the amount to: 09708856182
3. Reference: SkyWing Airlines
4. Keep your transaction screenshot

📧 CONFIRMATION:
Your e-ticket will be sent to ${window.bookingData.guest_email || window.bookingData.guest_phone} once payment is verified (1-2 hours).

Thank you for flying with SkyWing Airlines!
        `;
        
        setTimeout(() => {
            alert(confirmationMessage);
            // Redirect to homepage or booking info
            showCustomerSection('search');
            // Reset form
            document.getElementById('bookingFormCard').style.display = 'block';
            document.getElementById('bookingSummaryCard').style.display = 'none';
        }, 500);
        
    } catch (e) { 
        notify.error('✕ Booking Error', e.message); 
    }
}

async function renderCustomerBookings() {
    const tbody = document.querySelector('#customerBookingsTable tbody');
    if (!tbody) return;
    try {
        const bookings = await api('GET', '/bookings/my');
        tbody.innerHTML = bookings.map(b => `
            <tr>
                <td>${b.booking_code}</td>
                <td>${b.flight?.flight_number} (${b.flight?.from_city} → ${b.flight?.to_city})</td>
                <td>${formatPhilippineDateShort(b.created_at)}</td>
                <td>${b.num_passengers}</td>
                <td>₱${Number(b.amount).toLocaleString()}</td>
                <td>${b.status}${b.assigned_seats ? ' • Seats: ' + b.assigned_seats.join(', ') : ''}${b.payment_method ? ' • ' + b.payment_method : ''}</td>
                <td>
                    <div class="actions-cell">
                        <button class="actions-dropdown-btn" onclick="toggleActionMenu(this)">select</button>
                        <div class="actions-dropdown-menu">
                            ${b.status.startsWith('Pending') ? `<button class="paid" onclick="payBooking('${b.id}','${b.payment_method || 'Card'}'); closeActionMenu(this)">Pay Now</button>` : ''}
                            ${b.status === 'Confirmed' && b.e_ticket ? `<button class="assign" onclick="downloadETicket('${b.id}'); closeActionMenu(this)">E-Ticket</button>` : ''}
                            <button class="cancel" onclick="cancelBookingById('${b.id}'); closeActionMenu(this)">Cancel</button>
                        </div>
                    </div>
                </td>
            </tr>
        `).join('');
    } catch (e) { tbody.innerHTML = `<tr><td colspan="7">Error: ${e.message}</td></tr>`; }
}

function payBooking(bookingId, method) {
    document.getElementById('payBookingId').value = bookingId;
    const methodSelect = document.getElementById('paymentFormMethod');
    if (methodSelect) methodSelect.value = method || 'Card';
    document.getElementById('cardNumber').value  = '';
    document.getElementById('cardExpiry').value  = '';
    document.getElementById('cardCVC').value     = '';
    document.getElementById('txRef').value       = '';
    document.getElementById('receiptFile').value = '';
    
    // Fetch booking details and populate the payment form
    api('GET', `/bookings/${bookingId}`).then(booking => {
        document.getElementById('paymentFlightNumber').textContent = booking.flight?.flight_number || '—';
        document.getElementById('paymentPassenger').textContent = booking.passenger_name || '—';
        document.getElementById('paymentAmount').textContent = '₱' + Number(booking.amount).toLocaleString('en-PH');
        document.getElementById('paymentStatus').textContent = booking.status || 'Pending';
    }).catch(e => console.error('Error loading booking:', e.message));
    
    updatePaymentFormVisibility();
    document.getElementById('paymentForm').classList.remove('hidden');
    showCustomerSection('payment');
}

function updatePaymentFormVisibility() {
    const method   = document.getElementById('paymentFormMethod').value;
    const card     = document.getElementById('cardFields');
    const wallet   = document.getElementById('walletFields');
    const btnMark  = document.getElementById('btnMarkPaid');
    const btnPay   = document.getElementById('btnPayNow');
    if (method === 'Card') {
        card.classList.remove('hidden'); wallet.classList.add('hidden'); btnMark.classList.add('hidden'); btnPay.classList.remove('hidden');
    } else if (method === 'GCash' || method === 'PayMaya') {
        card.classList.add('hidden'); wallet.classList.remove('hidden'); btnMark.classList.add('hidden'); btnPay.classList.remove('hidden');
    } else if (method === 'Pay on Arrival') {
        card.classList.add('hidden'); wallet.classList.add('hidden'); btnMark.classList.remove('hidden'); btnPay.classList.add('hidden');
    }
}

async function processPaymentForm(event) {
    event.preventDefault();
    const bookingId = document.getElementById('payBookingId').value;
    const method    = document.getElementById('paymentFormMethod').value;
    let   reference = null;

    if (method === 'Card') {
        const num = (document.getElementById('cardNumber').value || '').replace(/\s+/g,'');
        const exp = (document.getElementById('cardExpiry').value || '').trim();
        const cvc = (document.getElementById('cardCVC').value || '').trim();
        if (!/^[0-9]{12,19}$/.test(num))         return notify.error('✕ Invalid Card', 'Enter a valid card number (12-19 digits)');
        if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(exp)) return notify.error('✕ Invalid Expiry', 'Expiry must be MM/YY');
        if (!/^[0-9]{3,4}$/.test(cvc))           return notify.error('✕ Invalid CVC', 'Enter a valid CVC');
        reference = 'CC-xxxx-' + num.slice(-4);
    } else if (method === 'GCash' || method === 'PayMaya') {
        reference = (document.getElementById('txRef').value || '').trim();
        if (!reference) return notify.error('✕ Required Field', 'Enter transaction reference');
    }

    try {
        const booking = await api('POST', `/bookings/${bookingId}/pay`, { payment_method: method, reference });
        notify.success('✓ Payment Successful', `Payment complete! Seats: ${(booking.assigned_seats || []).join(', ')}`);
        document.getElementById('paymentForm').classList.add('hidden');
        renderCustomerBookings(); renderETickets(); renderBookingHistory(); renderCustomerUpcomingTrips(); renderPendingPayments();
    } catch (e) { notify.error('✕ Payment Failed', e.message); }
}

async function markPaymentReceived(bookingId) {
    try {
        const booking = await api('POST', `/bookings/${bookingId}/mark-paid`);
        notify.success('✓ Payment Recorded', `Payment recorded! Seats: ${(booking.assigned_seats || []).join(', ')}`);
        document.getElementById('paymentForm').classList.add('hidden');
        renderCustomerBookings(); renderETickets(); renderBookingHistory(); renderCustomerUpcomingTrips(); renderPendingPayments();
    } catch (e) { notify.error('✕ Error', e.message); }
}

async function renderPendingPayments() {
    const out = document.getElementById('pendingPayments');
    if (!out) return;
    try {
        const bookings = await api('GET', '/bookings/my');
        const list = bookings.filter(b => b.status && b.status.startsWith('Pending'));
        if (!list.length) { out.innerHTML = '<p style="color:#999;text-align:center;padding:2rem;">No pending payments.</p>'; return; }
        out.innerHTML = list.map(b => `
            <div class="content-card" style="display:grid;grid-template-columns:1fr auto;gap:1.5rem;align-items:center;margin-bottom:1rem;">
                <div>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:0.75rem;">
                        <div>
                            <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;">Flight</div>
                            <div style="font-size:1.2rem;font-weight:700;color:var(--dark-brown);">${b.flight?.flight_number || '—'}</div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;">Passenger</div>
                            <div style="font-size:1rem;font-weight:600;color:var(--dark-brown);">${b.passenger_name || '—'}</div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;">Amount</div>
                            <div style="font-size:1.2rem;font-weight:700;color:var(--gold-accent);">₱${Number(b.amount).toLocaleString('en-PH')}</div>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;">
                        <div>
                            <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;">Method</div>
                            <div style="font-size:0.95rem;color:var(--dark-brown);">${b.payment_method || 'Not Selected'}</div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:#999;text-transform:uppercase;font-weight:600;margin-bottom:0.25rem;">Status</div>
                            <div style="font-size:0.95rem;color:#f39c12;font-weight:600;">${b.status}</div>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="payBooking('${b.id}','${b.payment_method || 'Card'}')">Pay Now</button>
            </div>
        `).join('');
    } catch (e) { out.innerHTML = '<p style="color:red;text-align:center;">Error loading payments.</p>'; }
}

async function renderTransactionHistory() {
    const out = document.getElementById('transactionHistory');
    if (!out) return;
    try {
        // Get customer's own transactions
        const txs = await api('GET', '/my-transactions');
        if (!txs || txs.length === 0) { 
            out.innerHTML = '<h4>Transaction History</h4><p style="color:#888;">No transactions yet.</p>'; 
            return; 
        }
        out.innerHTML = `
            <h4 style="margin-top:1.5rem;margin-bottom:1rem;color:var(--dark-brown);border-bottom:2px solid var(--gold-accent);padding-bottom:0.5rem;">📊 Transaction History</h4>
            <table style="width:100%;border-collapse:collapse;">
                <thead><tr style="background:#3E2723;border-bottom:2px solid var(--gold-accent);">
                    <th style="padding:.75rem;text-align:left;color:white;font-weight:600;">Transaction ID</th>
                    <th style="padding:.75rem;text-align:left;color:white;font-weight:600;">Booking</th>
                    <th style="padding:.75rem;text-align:left;color:white;font-weight:600;">Method</th>
                    <th style="padding:.75rem;text-align:right;color:white;font-weight:600;">Amount</th>
                    <th style="padding:.75rem;text-align:center;color:white;font-weight:600;">Status</th>
                    <th style="padding:.75rem;text-align:left;color:white;font-weight:600;">Date</th>
                    <th style="padding:.75rem;text-align:left;color:white;font-weight:600;">Reference</th>
                </tr></thead>
                <tbody>
                    ${txs.map((t, idx) => {
                        const statusColor = t.status === 'Success' ? '#27ae60' : t.status === 'Failed' ? '#e74c3c' : '#f39c12';
                        const d = formatPhilippineDateShort(t.created_at);
                        return `<tr style="border-bottom:1px solid #eee;${idx%2===0?'background:#fafafa;':''}">
                            <td style="padding:.75rem;">${t.transaction_code}</td>
                            <td style="padding:.75rem;">${t.booking?.booking_code || t.booking_id}</td>
                            <td style="padding:.75rem;"><strong>${t.payment_method}</strong></td>
                            <td style="padding:.75rem;text-align:right;">₱${Number(t.amount).toLocaleString('en-PH',{minimumFractionDigits:2})}</td>
                            <td style="padding:.75rem;text-align:center;"><span style="background:${statusColor};color:white;padding:.25rem .65rem;border-radius:12px;font-size:.85rem;">${t.status}</span></td>
                            <td style="padding:.75rem;">${d}</td>
                            <td style="padding:.75rem;color:#999;">${t.reference || '—'}</td>
                        </tr>`;
                    }).join('')}
                </tbody>
            </table>`;
    } catch (e) { 
        console.error('Transaction history error:', e.message);
        out.innerHTML = '<h4>Transaction History</h4><p style="color:#888;">No transactions yet.</p>'; 
    }
}

async function renderETickets() {
    const out = document.getElementById('eticketsList');
    if (!out) return;
    try {
        const bookings = await api('GET', '/bookings/my');
        const list = bookings.filter(b => b.status === 'Confirmed' && b.e_ticket);
        if (!list.length) { out.innerHTML = '<p>No e-tickets available.</p>'; return; }
        out.innerHTML = list.map(b => `
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;">
                <div>${b.flight?.flight_number} • ${b.flight?.from_city} → ${b.flight?.to_city} • ${b.passenger_name} ${b.assigned_seats ? '• Seats: ' + b.assigned_seats.join(', ') : ''}</div>
                <div><button class="btn btn-primary" onclick="downloadETicket('${b.id}')">Download</button></div>
            </div>
        `).join('');
    } catch (e) { out.innerHTML = '<p>Error loading e-tickets.</p>'; }
}

async function downloadETicket(id) {
    const token = getToken();
    const url   = API_BASE + `/bookings/${id}/eticket`;
    const a     = document.createElement('a');
    a.href      = url;
    a.download  = `${id}-eticket.txt`;
    // For token-authenticated download, open in new tab
    window.open(url + '?token=' + token, '_blank');
}

async function renderBookingHistory() {
    const activeOut = document.getElementById('activeBookingsList');
    const cancelledOut = document.getElementById('cancelledBookingsList');
    if (!activeOut || !cancelledOut) return;
    try {
        const bookings = await api('GET', '/bookings/my');
        if (!bookings.length) { 
            activeOut.innerHTML = '<p>No bookings yet.</p>';
            cancelledOut.innerHTML = '<p>No cancelled bookings.</p>';
            return;
        }
        
        const activeBookings = bookings.filter(b => b.status !== 'Cancelled');
        const cancelledBookings = bookings.filter(b => b.status === 'Cancelled');
        
        activeOut.innerHTML = activeBookings.length === 0 
            ? '<p>No active bookings.</p>'
            : activeBookings.map(b => `
                <div style="padding:12px;border-bottom:1px solid #eee;">
                    <div><strong>${b.booking_code}</strong> • ${b.flight?.flight_number} • ${b.flight?.from_city} → ${b.flight?.to_city}</div>
                    <div style="font-size:0.9rem;color:#666;">₱${Number(b.amount).toLocaleString()} • ${b.status}</div>
                </div>
            `).join('');
        
        cancelledOut.innerHTML = cancelledBookings.length === 0
            ? '<p>No cancelled bookings.</p>'
            : cancelledBookings.map(b => `
                <div style="padding:12px;border-bottom:1px solid #eee;">
                    <div><strong>${b.booking_code}</strong> • ${b.flight?.flight_number} • ${b.flight?.from_city} → ${b.flight?.to_city}</div>
                    <div style="font-size:0.9rem;color:#666;">₱${Number(b.amount).toLocaleString()} • ${b.status}</div>
                </div>
            `).join('');
    } catch (e) { 
        activeOut.innerHTML = '<p>Error loading history.</p>';
        cancelledOut.innerHTML = '<p>Error loading history.</p>';
    }
}

async function cancelBookingById(id) {
    if (!confirm('Cancel this booking?')) return;
    try {
        await api('POST', `/bookings/${id}/cancel`);
        notify.success('✓ Cancelled', 'Booking has been cancelled.');
        renderCustomerBookings(); renderBookingHistory(); renderPendingPayments(); renderETickets(); renderCustomerUpcomingTrips();
    } catch (e) { notify.error('✕ Error', e.message); }
}

/* ──────────────────────────────────────────────────────────────
   Profile
────────────────────────────────────────────────────────────── */
function loadProfileForm() {
    const user = getUser();
    if (!user) return;
    document.getElementById('custName').value  = user.name;
    document.getElementById('custEmail').value = user.email;
    document.getElementById('custPhone').value = user.phone || '';
    const nameEls = document.querySelectorAll('#customerDashboard .sidebar .user-info div');
    if (nameEls[0]) nameEls[0].textContent = user.name;
}

async function saveProfile(event) {
    event.preventDefault();
    const name  = document.getElementById('custName').value;
    const email = document.getElementById('custEmail').value;
    const phone = document.getElementById('custPhone').value;
    // Update local storage (full API call to update user omitted for brevity — add PUT /api/user if needed)
    const user = getUser(); user.name = name; user.email = email; user.phone = phone; setUser(user);
    notify.success('✓ Profile Updated', 'Your profile has been updated successfully.');
    loadProfileForm();
}

async function changePassword(event) {
    event.preventDefault();
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmNewPassword').value;

    // Validate passwords match
    if (newPassword !== confirmPassword) {
        notify.error('✕ Password Mismatch', 'New passwords do not match. Please try again.');
        return;
    }

    // Validate new password length
    if (newPassword.length < 6) {
        notify.error('✕ Password Too Short', 'New password must be at least 6 characters long.');
        return;
    }

    // Validate current password is provided
    if (!currentPassword) {
        notify.error('✕ Required Field', 'Please enter your current password.');
        return;
    }

    try {
        await api('POST', '/change-password', { current_password: currentPassword, password: newPassword });
        notify.success('✓ Password Changed', 'Your password has been updated successfully.');
        
        // Clear the form
        document.getElementById('currentPassword').value = '';
        document.getElementById('newPassword').value = '';
        document.getElementById('confirmNewPassword').value = '';
    } catch (e) {
        notify.error('✕ Password Change Failed', e.message);
    }
}

/* ──────────────────────────────────────────────────────────────
   Dropdown helpers
────────────────────────────────────────────────────────────── */
function toggleActionMenu(btn) {
    const menu = btn.nextElementSibling;
    document.querySelectorAll('.actions-dropdown-menu.show').forEach(m => { if (m !== menu) m.classList.remove('show'); });
    menu.classList.toggle('show');
}
function closeActionMenu(btn) {
    const menu = btn.closest('.actions-dropdown-menu');
    if (menu) menu.classList.remove('show');
}
document.addEventListener('click', function (e) {
    if (!e.target.closest('.actions-cell')) {
        document.querySelectorAll('.actions-dropdown-menu.show').forEach(m => m.classList.remove('show'));
    }
});