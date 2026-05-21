<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyWing Airlines - Reservation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Notification Container -->
    <div id="notificationContainer" class="notification-container"></div>

    <!-- Landing Page -->
    <div class="landing-page" id="landingPage">
        <header class="landing-header">
            <div class="header-content">
                <div class="logo">✈️ SkyWing Airlines</div>
                <div class="auth-buttons">
                    <button class="btn btn-secondary" onclick="showLogin()">Login</button>
                    <button class="btn btn-primary" onclick="showRegister()">Register</button>
                </div>
            </div>
        </header>

        <section class="hero-section">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Experience the Art of Travel</h1>
                <p>Book flights to over 150 destinations worldwide with unmatched luxury, comfort, and punctuality.</p>
                
                <div class="flight-search-card">
                    <h2>Find Your Perfect Journey</h2>
                    <div class="search-grid">
                        <div class="input-group">
                            <label for="fromCity">From</label>
                            <input type="text" id="fromCity" placeholder="Departure City" value="Manila">
                        </div>
                        <div class="input-group">
                            <label for="toCity">To</label>
                            <input type="text" id="toCity" placeholder="Arrival City" value="Cebu">
                        </div>
                        <div class="input-group">
                            <label for="tripType">Trip Type</label>
                            <select id="tripType" onchange="toggleReturnDate()">
                                <option value="one-way">One-way</option>
                                <option value="round-trip">Round-trip</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="departDate">Departure Date</label>
                            <input type="date" id="departDate" value="2026-02-15" min="2026-03-07">
                        </div>
                        <div class="input-group" id="returnDateGroup" style="display:none;">
                            <label for="returnDate">Return Date</label>
                            <input type="date" id="returnDate" min="2026-03-07">
                        </div>
                        <div class="input-group">
                            <label for="passengers">Passengers</label>
                            <select id="passengers">
                                <option value="1">1 Passenger</option>
                                <option value="2">2 Passengers</option>
                                <option value="3">3 Passengers</option>
                                <option value="4">4 Passengers</option>
                                <option value="5">5+ Passengers</option>
                            </select>
                        </div>
                    </div>
                    <button class="btn-search" onclick="searchFlights()">Search Flights</button>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; color: var(--dark-brown);">Why Fly With SkyWing?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🥂</div>
                    <h3>Luxury Service</h3>
                    <p>Enjoy gourmet meals and premium beverages prepared by top chefs, served with a smile at 30,000 feet.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💺</div>
                    <h3>Extra Comfort</h3>
                    <p>Our spacious seating and advanced legroom ensure you arrive at your destination feeling refreshed and relaxed.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌍</div>
                    <h3>Global Access</h3>
                    <p>With a network spanning 6 continents, we connect you to the world's most exciting destinations seamlessly.</p>
                </div>
            </div>
        </section>

        <section class="flights-section" id="flightsSection">
            <h2>Trending Flights</h2>
            <p class="subtitle">Popular destinations chosen by travelers this week</p>
            <div id="flightsList">
                <!-- Flight cards will be dynamically inserted here -->
            </div>
        </section>

        <!-- Footer -->
        <footer class="landing-footer">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="logo">✈️ SkyWing Airlines</div>
                    <p>Elevating travel standards since 1995. We are committed to providing safe, luxurious, and reliable air travel services across the globe.</p>
                    <div class="social-icons">
                        <div class="social-icon">📘</div>
                        <div class="social-icon">🐦</div>
                        <div class="social-icon">📸</div>
                        <div class="social-icon">📺</div>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul class="footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Press Room</a></li>
                        <li><a href="#">Sustainability</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Support</h4>
                    <ul class="footer-links">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Baggage Policy</a></li>
                        <li><a href="#">Refund Policy</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Newsletter</h4>
                    <p>Subscribe for exclusive offers and travel updates.</p>
                    <form class="newsletter-form" onsubmit="event.preventDefault(); notify.success('✓ Subscribed', 'Thank you for subscribing to our newsletter!');">
                        <input type="email" placeholder="Your email address" required>
                        <button type="submit">→</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; 2026 SkyWing Airlines. All rights reserved.
            </div>
        </footer>
    </div>

    <!-- Admin Dashboard -->
    <div class="dashboard-container" id="adminDashboard">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">SkyWing</div>
                <div class="user-info">
                    <div>Admin User</div>
                    <span class="user-role">Administrator</span>
                </div>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a class="nav-link active" onclick="showAdminSection('dashboard')"><span class="nav-icon">📊</span><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('flights')"><span class="nav-icon">✈️</span><span>Flight Management</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('aircraft')"><span class="nav-icon">🛩️</span><span>Aircraft Details</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('schedules')"><span class="nav-icon">📅</span><span>Flight Schedules</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('pricing')"><span class="nav-icon">💰</span><span>Ticket Pricing</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('seats')"><span class="nav-icon">💺</span><span>Seat Management</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('staff')"><span class="nav-icon">👥</span><span>Staff Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('customers')"><span class="nav-icon">👤</span><span>Customer Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('bookings')"><span class="nav-icon">📝</span><span>All Bookings</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showAdminSection('reports')"><span class="nav-icon">📈</span><span>Sales Reports</span></a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title">Admin Dashboard</h1>
                <button class="btn-logout" onclick="logout()">Logout</button>
            </div>

            <!-- Dashboard Section -->
            <div id="adminDashboardSection" class="dashboard-section">
                <div class="stats-grid">
                    <div class="stat-card" onclick="toggleStatDetails('todaysSales')" style="cursor:pointer;"><div class="stat-label">Today's Sales</div><div class="stat-value">₱24,580</div></div>
                    <div class="stat-card" onclick="toggleStatDetails('weeklySales')" style="cursor:pointer;"><div class="stat-label">Weekly Sales</div><div class="stat-value">₱168,420</div></div>
                    <div class="stat-card" onclick="toggleStatDetails('monthlySales')" style="cursor:pointer;"><div class="stat-label">Monthly Sales</div><div class="stat-value">₱742,900</div></div>
                    <div class="stat-card" onclick="toggleStatDetails('totalBookings')" style="cursor:pointer;"><div class="stat-label">Total Bookings</div><div class="stat-value">1,247</div></div>
                    <div class="stat-card" onclick="toggleStatDetails('activeFlights')" style="cursor:pointer;"><div class="stat-label">Active Flights</div><div class="stat-value">45</div></div>
                    <div class="stat-card" onclick="toggleStatDetails('availableSeats')" style="cursor:pointer;"><div class="stat-label">Available Seats</div><div class="stat-value">2,834</div></div>
                </div>

                <div class="content-card" id="todaysSalesCard" style="display:none;">
                    <h3>📅 Today's Sales Details</h3>
                    <div id="todaysSalesTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Time</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Customer</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Status</th></tr></thead><tbody id="todaysSalesBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="monthlySalesCard" style="display:none;">
                    <h3>📊 Monthly Sales Details</h3>
                    <div id="monthlySalesTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Date</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Customer</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Status</th></tr></thead><tbody id="monthlySalesBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="totalBookingsCard" style="display:none;">
                    <h3>📝 All Bookings</h3>
                    <div id="totalBookingsTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Booking ID</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Customer</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Status</th></tr></thead><tbody id="totalBookingsBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="activeFlightsCard" style="display:none;">
                    <h3>✈️ Active Flights</h3>
                    <div id="activeFlightsTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight No.</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Route</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Departure</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Aircraft</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Status</th></tr></thead><tbody id="activeFlightsBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="availableSeatsCard" style="display:none;">
                    <h3>💺 Available Seats by Flight</h3>
                    <div id="availableSeatsTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight No.</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Route</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Available Seats</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Total Capacity</th></tr></thead><tbody id="availableSeatsBody"><tr><td colspan="4" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card">
                    <h3>📊 Weekly Sales Overview</h3>
                    <div id="weeklySalesChart" style="margin-top:1rem;">
                        <table style="width:100%;border-collapse:collapse;">
                            <thead>
                                <tr style="background:#3E2723;color:white;">
                                    <th style="padding:0.75rem;text-align:left;font-weight:600;">Day</th>
                                    <th style="padding:0.75rem;text-align:right;font-weight:600;">Sales</th>
                                    <th style="padding:0.75rem;text-align:right;font-weight:600;">Bookings</th>
                                    <th style="padding:0.75rem;text-align:center;font-weight:600;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="weeklySalesBody">
                                <tr><td colspan="4" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="content-card">
                    <h3>✈️ Recent Flights</h3>
                    <div id="recentFlightsList" style="margin-top:1rem;"></div>
                </div>
            </div>

            <!-- Flight Management Section -->
            <div id="adminFlightsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Add / Edit Flight</h3>
                    <form onsubmit="addFlight(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Flight Number</label><input type="text" id="adminFlightNumber" placeholder="SW101" required></div>
                            <div class="input-group"><label>Aircraft</label><select id="adminAircraft"><option>Boeing 737-800</option><option>Airbus A320</option></select></div>
                            <div class="input-group"><label>From</label><input type="text" id="adminFrom" placeholder="Origin City" required></div>
                            <div class="input-group"><label>To</label><input type="text" id="adminTo" placeholder="Destination City" required></div>
                            <div class="input-group"><label>Departure Time</label><select id="adminDeparture" required></select></div>
                            <div class="input-group"><label>Arrival Time</label><select id="adminArrival" required></select></div>
                            <div id="flightPriceGroup" class="input-group"><label>Price (₱)</label><input type="number" id="adminPrice" required></div>
                            <div id="flightSeatsGroup" class="input-group"><label>Available Seats</label><input type="number" id="adminAvailable" required></div>
                            <input type="hidden" id="adminEditingId">
                        </div>
                        <div style="display:flex;gap:10px;">
                            <button type="submit" id="flightSubmitBtn" class="btn-submit">Save Flight</button>
                            <button type="button" class="btn btn-secondary" onclick="resetFlightForm()">Reset</button>
                        </div>
                    </form>
                </div>
                <div class="content-card">
                    <h3>All Flights</h3>
                    <table>
                        <thead><tr><th>Flight No.</th><th>Route</th><th>Aircraft</th><th>Departure</th><th>Arrival</th><th>Seats</th><th>Price</th><th>Actions</th></tr></thead>
                        <tbody id="adminFlightsTable"></tbody>
                    </table>
                </div>
            </div>

            <!-- Other Admin Sections (Simplified) -->
            <div id="adminAircraftSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Aircraft Details</h3>
                    <form onsubmit="addAircraft(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Model</label><input type="text" id="airModel" required></div>
                            <div class="input-group"><label>Capacity</label><input type="number" id="airCapacity" required></div>
                        </div>
                        <button class="btn-submit" type="submit">Add Aircraft</button>
                    </form>
                    <table style="margin-top:1rem;"><thead><tr><th>Model</th><th>Capacity</th><th>Status</th><th>Maintenance Reason</th><th>Actions</th></tr></thead><tbody id="adminAircraftTable"></tbody></table>
                </div>
                <div class="content-card" id="maintenanceCard" style="display:none;">
                    <h3>🔧 Aircraft Maintenance</h3>
                    <form onsubmit="startAircraftMaintenance(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Aircraft</label><select id="maintenanceAircraft" required></select></div>
                            <div class="input-group"><label>Maintenance Reason</label><input type="text" id="maintenanceReason" placeholder="Engine check, tire replacement, etc." required></div>
                        </div>
                        <button type="submit" class="btn-submit">Start Maintenance</button>
                    </form>
                </div>
            </div>
            <div id="adminSchedulesSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Flight Schedules</h3>
                    <form onsubmit="addSchedule(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Flight</label><select id="scheduleFlight"></select></div>
                            <div class="input-group"><label>Date</label><input type="date" id="scheduleDate" required min="2026-03-07"></div>
                            <div class="input-group"><label>Departure Time</label><input type="time" id="scheduleDepTime" required></div>
                        </div>
                        <button class="btn-submit" type="submit">Add Schedule</button>
                    </form>
                    <table style="margin-top:1rem;"><thead><tr style="background:#3E2723;color:white;"><th style="color:white;padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="color:white;padding:0.75rem;text-align:left;font-weight:600;">Route</th><th style="color:white;padding:0.75rem;text-align:left;font-weight:600;">Date</th><th style="color:white;padding:0.75rem;text-align:left;font-weight:600;">Departure</th><th style="color:white;padding:0.75rem;text-align:left;font-weight:600;">Aircraft</th></tr></thead><tbody id="adminSchedulesTable"></tbody></table>
                </div>
            </div>
            <div id="adminPricingSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Ticket Pricing</h3>
                    <table><thead><tr><th>Flight</th><th>Price</th></tr></thead><tbody id="adminPricingTable"></tbody>
                    <tfoot><tr><td style="font-weight:bold;">Total</td><td id="pricingTotal" style="font-weight:bold;"></td></tr></tfoot></table>
                    <div style="margin-top:1rem;"><button class="btn-submit" onclick="applyPriceMultiplier()">Apply 10% Increase to All</button></div>
                </div>
            </div>
            <div id="adminSeatsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Seat Management</h3>
                    <table><thead><tr><th>Flight</th><th>Available Seats</th><th>Update</th></tr></thead><tbody id="adminSeatsTable"></tbody></table>
                </div>
            </div>
            <div id="adminStaffSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Staff Accounts</h3>
                    <form onsubmit="addStaff(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Name</label><input type="text" id="staffName" required></div>
                            <div class="input-group"><label>Email</label><input type="email" id="staffEmail" required></div>
                            <div class="input-group"><label>Phone</label><input type="tel" id="staffPhone" required></div>
                            <div class="input-group"><label>Password</label><input type="password" id="staffPassword" required></div>
                            <div class="input-group"><label>Confirm Password</label><input type="password" id="staffConfirmPassword" required></div>
                        </div>
                        <button class="btn-submit" type="submit">Add Staff</button>
                    </form>
                    <table style="margin-top:1rem;"><thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead><tbody id="adminStaffTable"></tbody></table>
                </div>
            </div>
            <div id="adminCustomersSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Customer Accounts</h3>
                    <table style="width:100%;"><thead><tr><th>Name</th><th>Email</th><th>Bookings</th></tr></thead><tbody id="adminCustomersTable"></tbody></table>
                </div>
            </div>
            <div id="adminBookingsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>All Bookings</h3>
                    <table style="width:100%;"><thead><tr><th>Booking ID</th><th>Customer</th><th>Flight</th><th>Passengers</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead><tbody id="adminBookingsTable"></tbody></table>
                </div>
            </div>
            <div id="adminReportsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>📊 Sales Reports Summary</h3>
                    <div id="adminReportsContent" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.5rem;"></div>
                </div>

                <div class="content-card">
                    <h3>💳 Revenue by Payment Method</h3>
                    <table style="width:100%;border-collapse:collapse;margin-top:1rem;">
                        <thead>
                            <tr style="background:#3E2723;color:white;">
                                <th style="padding:0.75rem;text-align:left;font-weight:600;">Payment Method</th>
                                <th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th>
                                <th style="padding:0.75rem;text-align:center;font-weight:600;">Transactions</th>
                                <th style="padding:0.75rem;text-align:right;font-weight:600;">Percentage</th>
                            </tr>
                        </thead>
                        <tbody id="paymentMethodTable">
                            <tr><td colspan="4" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="content-card">
                    <h3>📈 Booking Status Summary</h3>
                    <div id="bookingStatusSummary" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-top:1rem;"></div>
                </div>

                <div class="content-card">
                    <h3>🔝 Top 5 Flights by Revenue</h3>
                    <table style="width:100%;border-collapse:collapse;margin-top:1rem;">
                        <thead>
                            <tr style="background:#3E2723;color:white;">
                                <th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th>
                                <th style="padding:0.75rem;text-align:left;font-weight:600;">Route</th>
                                <th style="padding:0.75rem;text-align:right;font-weight:600;">Revenue</th>
                                <th style="padding:0.75rem;text-align:center;font-weight:600;">Bookings</th>
                            </tr>
                        </thead>
                        <tbody id="topFlightsTable">
                            <tr><td colspan="4" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="content-card">
                    <h3>👥 Customer Statistics</h3>
                    <div id="customerStatsContent" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1rem;margin-top:1rem;"></div>
                </div>

                <div style="margin-top:1rem;"><button class="btn-submit" onclick="renderEnhancedSalesReports()">Refresh Reports</button></div>
            </div>
        </main>
    </div>

    <!-- Staff Dashboard -->
    <div class="dashboard-container" id="staffDashboard">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">SkyWing</div>
                <div class="user-info"><div>Staff User</div><span class="user-role">Booking Agent</span></div>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a class="nav-link active" onclick="showStaffSection('dashboard')"><span class="nav-icon">📊</span><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showStaffSection('create-booking')"><span class="nav-icon">➕</span><span>Create Booking</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showStaffSection('manage-bookings')"><span class="nav-icon">📝</span><span>Manage Bookings</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showStaffSection('flight-schedules')"><span class="nav-icon">📅</span><span>Flight Schedules</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showStaffSection('seat-assignment')"><span class="nav-icon">💺</span><span>Full Seat Assignment</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showStaffSection('cancellations')"><span class="nav-icon">❌</span><span>Cancellations</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showStaffSection('boarding')"><span class="nav-icon">✅</span><span>Passenger Boarding</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showStaffSection('passenger-list')"><span class="nav-icon">👥</span><span>Passenger List</span></a></li>
            </ul>
        </aside>
        <main class="main-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title">Staff Dashboard</h1>
                <button class="btn-logout" onclick="logout()">Logout</button>
            </div>
            <div id="staffDashboardSection" class="dashboard-section">
                <div class="stats-grid">
                    <div class="stat-card" onclick="toggleStaffStatDetails('todaysBookings')" style="cursor:pointer;"><div class="stat-label">Today's Bookings</div><div class="stat-value">28</div></div>
                    <div class="stat-card" onclick="toggleStaffStatDetails('pending')" style="cursor:pointer;"><div class="stat-label">Pending</div><div class="stat-value">7</div></div>
                    <div class="stat-card" onclick="toggleStaffStatDetails('confirmed')" style="cursor:pointer;"><div class="stat-label">Confirmed</div><div class="stat-value">18</div></div>
                    <div class="stat-card" onclick="toggleStaffStatDetails('cancelled')" style="cursor:pointer;"><div class="stat-label">Cancelled</div><div class="stat-value">3</div></div>
                    <div class="stat-card" onclick="toggleStaffStatDetails('inProgressFlights')" style="cursor:pointer;"><div class="stat-label">In Progress Flights</div><div class="stat-value">6</div></div>
                </div>

                <div class="content-card"><h3>⚡ Quick Actions</h3><div style="display:flex;gap:10px;flex-wrap:wrap;"><button class="btn-submit" onclick="showStaffSection('create-booking')">New Booking</button><button class="btn" onclick="toggleStaffStatDetails('todaysBookings')">View Today's Bookings</button><button class="btn" onclick="toggleStaffStatDetails('pending')">View Pending</button></div></div>

                <div class="content-card" id="todaysBookingsCard" style="display:none;">
                    <h3>📋 Today's Bookings</h3>
                    <div id="todaysBookingsTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Booking ID</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Passenger</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Status</th></tr></thead><tbody id="todaysBookingsBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="pendingCard" style="display:none;">
                    <h3>⏳ Pending Bookings</h3>
                    <div id="pendingTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Booking ID</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Passenger</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Created</th></tr></thead><tbody id="pendingBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="confirmedCard" style="display:none;">
                    <h3>✅ Confirmed Bookings</h3>
                    <div id="confirmedTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Booking ID</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Passenger</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Confirmed Date</th></tr></thead><tbody id="confirmedBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="cancelledCard" style="display:none;">
                    <h3>❌ Cancelled Bookings</h3>
                    <div id="cancelledTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Booking ID</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Passenger</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight</th><th style="padding:0.75rem;text-align:right;font-weight:600;">Amount</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Cancelled Date</th></tr></thead><tbody id="cancelledBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>

                <div class="content-card" id="inProgressFlightsCard" style="display:none;">
                    <h3>🚀 In Progress Flights (Today)</h3>
                    <div id="inProgressFlightsTable" style="margin-top:1rem;overflow-x:auto;"><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#3E2723;color:white;"><th style="padding:0.75rem;text-align:left;font-weight:600;">Flight No.</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Route</th><th style="padding:0.75rem;text-align:left;font-weight:600;">Departure</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Bookings</th><th style="padding:0.75rem;text-align:center;font-weight:600;">Status</th></tr></thead><tbody id="inProgressFlightsBody"><tr><td colspan="5" style="text-align:center;padding:1rem;color:#999;">Loading...</td></tr></tbody></table></div>
                </div>
            </div>
            <div id="staffCreateBookingSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Create New Booking</h3>
                    <form onsubmit="staffCreateBooking(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Flight</label><select id="staffCreateFlight"></select></div>
                            <div class="input-group"><label>Passenger Name</label><input type="text" id="staffPassengerName" required></div>
                            <div class="input-group"><label>Passengers</label><select id="staffPassengers"><option value="1">1</option><option value="2">2</option><option value="3">3</option></select></div>
                            <div class="input-group"><label>Seat Preference</label><select id="staffSeatPref"><option>Any</option><option>Aisle</option><option>Window</option></select></div>
                            <div class="input-group"><label>Payment Method</label><select id="staffPaymentMethod"><option value="Card">Card</option><option value="GCash">GCash</option><option value="Pay on Arrival">Pay on Arrival</option></select></div>
                            <div class="input-group"><label>Confirm & Assign Seats Now?</label><select id="staffAssignNow"><option value="yes">Yes</option><option value="no">No</option></select></div>
                        </div>
                        <button type="submit" class="btn-submit">Create Booking</button>
                    </form>
                </div>
            </div>
            <div id="staffManageBookingsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Manage Bookings</h3>
                    <table id="staffBookingsTable">
                        <thead><tr><th>Booking ID</th><th>Passenger</th><th>Flight</th><th>Passengers</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div id="staffFlightSchedulesSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>📅 Flight Schedules</h3>
                    <p style="color:#666;margin-bottom:1rem;">View and manage all scheduled flights</p>
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:#3E2723;border-bottom:2px solid var(--gold-accent);">
                                <th style="padding:0.75rem;text-align:left;font-weight:600;color:white;">Schedule ID</th>
                                <th style="padding:0.75rem;text-align:left;font-weight:600;color:white;">Flight</th>
                                <th style="padding:0.75rem;text-align:left;font-weight:600;color:white;">Route</th>
                                <th style="padding:0.75rem;text-align:left;font-weight:600;color:white;">Date</th>
                                <th style="padding:0.75rem;text-align:left;font-weight:600;color:white;">Departure</th>
                                <th style="padding:0.75rem;text-align:left;font-weight:600;color:white;">Aircraft</th>
                                <th style="padding:0.75rem;text-align:center;font-weight:600;color:white;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="staffFlightSchedulesTable" style="font-size:0.95rem;"></tbody>
                    </table>
                </div>
            </div>
            <div id="staffSeatAssignmentSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Full Seat Assignment</h3>
                    <div id="unassignedList"></div>
                </div>
            </div>
            <div id="staffCancellationsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Cancellations</h3>
                    <div id="cancellationsList"></div>
                </div>
            </div>
            <div id="staffBoardingSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Passenger Boarding</h3>
                    <div class="form-grid">
                        <div class="input-group"><label>Booking ID</label><input type="text" id="boardingBookingId" placeholder="Enter Booking ID"></div>
                        <div class="input-group"><label>Flight</label><select id="boardingFlight"></select></div>
                    </div>
                    <div style="display:flex;gap:10px;"><button class="btn-submit" onclick="staffBoardPassengerById()">Board</button><button class="btn" onclick="renderBoardingList()">Show Today's Flights</button></div>
                    <div id="boardingResults" style="margin-top:1rem;"></div>
                </div>
            </div>
            <div id="staffPassengerListSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Passenger List</h3>
                    <div class="input-group"><label>Select Flight</label><select id="passengerListFlight"></select></div>
                    <div id="passengerListResults" style="margin-top:1rem;"></div>
                </div>
            </div>
        </main>
    </div>

    <!-- Customer Dashboard -->
    <div class="dashboard-container" id="customerDashboard">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">SkyWing</div>
                <div class="user-info"><div>Customer User</div><span class="user-role">Passenger</span></div>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a class="nav-link active" onclick="showCustomerSection('dashboard')"><span class="nav-icon">🏠</span><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showCustomerSection('search')"><span class="nav-icon">🔍</span><span>Search Flights</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showCustomerSection('book')"><span class="nav-icon">✈️</span><span>Book Ticket</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showCustomerSection('my-bookings')"><span class="nav-icon">📝</span><span>My Bookings</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showCustomerSection('payment')"><span class="nav-icon">💳</span><span>Payment</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showCustomerSection('e-tickets')"><span class="nav-icon">🎫</span><span>E-Tickets</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showCustomerSection('booking-history')"><span class="nav-icon">📚</span><span>Booking History</span></a></li>
                <li class="nav-item"><a class="nav-link" onclick="showCustomerSection('profile')"><span class="nav-icon">👤</span><span>My Profile</span></a></li>
            </ul>
        </aside>
        <main class="main-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title">Welcome Back!</h1>
                <button class="btn-logout" onclick="logout()">Logout</button>
            </div>
            <div id="customerDashboardSection" class="dashboard-section">
                <div class="content-card">
                    <h3>Your Upcoming Trips</h3>
                    <div class="flight-card">
                        <div class="flight-route-info">
                            <div class="flight-route">New York → Los Angeles</div>
                        </div>
                        <div class="flight-price">Confirmed</div>
                    </div>
                </div>
            </div>
            <div id="customerSearchSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Search Flights</h3>
                    <div class="form-grid">
                        <div class="input-group"><label>From</label><input type="text" id="custFrom" placeholder="Origin" value="Manila"></div>
                        <div class="input-group"><label>To</label><input type="text" id="custTo" placeholder="Destination" value="Cebu"></div>
                        <div class="input-group"><label>Trip Type</label><select id="custTripType" onchange="toggleCustReturnDate()"><option value="one-way">One-way</option><option value="round-trip">Round-trip</option></select></div>
                        <div class="input-group"><label>Departure</label><input type="date" id="custDepart" value="2026-02-15" min="2026-03-07"></div>
                        <div class="input-group" id="custReturnDateGroup" style="display:none;"><label>Return Date</label><input type="date" id="custReturn" min="2026-03-07"></div>
                        <div class="input-group"><label>Passengers</label><select id="custPassengers"><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5+</option></select></div>
                    </div>
                    <button class="btn-submit" onclick="searchCustomerFlights()">Search</button>
                    <div id="customerSearchResults" style="margin-top:1.5rem;"></div>
                </div>
            </div>
            <div id="customerBookSection" class="dashboard-section hidden">
                <!-- Flight Selection with Fare Bundles -->
                <div id="flightSelectionCard" class="content-card" style="display:none;">
                    <h3>Select Your Flight & Fare</h3>
                    
                    <!-- Outbound Flight -->
                    <div style="margin-bottom:2rem;padding-bottom:2rem;border-bottom:2px solid #ddd;">
                        <h4 style="margin-bottom:1rem;">Outbound Flight</h4>
                        <div id="outboundFlightInfo" style="background:#f9f9f9;padding:1.5rem;border-radius:8px;margin-bottom:1rem;">
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1rem;">
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">FROM</div>
                                    <div style="font-size:1.1rem;font-weight:600;" id="outboundFrom">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">DEPARTURE</div>
                                    <div style="font-size:1.3rem;font-weight:700;color:var(--gold-accent);" id="outboundDept">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">ARRIVAL</div>
                                    <div style="font-size:1.1rem;font-weight:600;" id="outboundArr">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">DURATION</div>
                                    <div style="font-size:1rem;font-weight:600;" id="outboundDur">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">DATE</div>
                                    <div style="font-size:1rem;font-weight:600;" id="outboundDate">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Return Flight (if round-trip) -->
                    <div id="returnFlightSection" style="margin-bottom:2rem;padding-bottom:2rem;border-bottom:2px solid #ddd;display:none;">
                        <h4 style="margin-bottom:1rem;">Return Flight</h4>
                        <div id="returnFlightInfo" style="background:#f9f9f9;padding:1.5rem;border-radius:8px;margin-bottom:1rem;">
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1rem;">
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">FROM</div>
                                    <div style="font-size:1.1rem;font-weight:600;" id="returnFrom">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">DEPARTURE</div>
                                    <div style="font-size:1.3rem;font-weight:700;color:var(--gold-accent);" id="returnDept">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">ARRIVAL</div>
                                    <div style="font-size:1.1rem;font-weight:600;" id="returnArr">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">DURATION</div>
                                    <div style="font-size:1rem;font-weight:600;" id="returnDur">—</div>
                                </div>
                                <div>
                                    <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">DATE</div>
                                    <div style="font-size:1rem;font-weight:600;" id="returnDate">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fare Bundles -->
                    <h4 style="margin-bottom:1.5rem;">Select Your Fare Bundle</h4>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1rem;margin-bottom:2rem;">
                        <!-- Basic Bundle -->
                        <div class="fare-bundle" onclick="selectFareBundle('basic')" style="border:2px solid #ddd;border-radius:8px;padding:1.5rem;cursor:pointer;transition:all 0.3s;">
                            <div style="font-weight:700;font-size:1.1rem;margin-bottom:0.5rem;color:var(--primary-brown);">SkyWing Basic</div>
                            <div style="font-size:0.9rem;color:#666;margin-bottom:1rem;">Budget-friendly option</div>
                            <ul style="list-style:none;padding:0;margin-bottom:1rem;font-size:0.9rem;">
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> Seat selection</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> 1 carry-on bag</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#999;">✗</span> No checked baggage</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#999;">✗</span> No meal included</li>
                            </ul>
                            <div style="font-size:1.4rem;font-weight:700;color:var(--gold-accent);margin-bottom:1rem;" id="basicPrice">₱2,990</div>
                            <button class="btn btn-primary" style="width:100%;padding:0.75rem;" onclick="event.stopPropagation()">Select Basic</button>
                        </div>

                        <!-- Standard Bundle -->
                        <div class="fare-bundle" onclick="selectFareBundle('standard')" style="border:3px solid var(--gold-accent);border-radius:8px;padding:1.5rem;cursor:pointer;transition:all 0.3s;background:#fffbf0;position:relative;">
                            <div style="position:absolute;top:-12px;left:15px;background:var(--gold-accent);color:white;padding:0.25rem 0.75rem;border-radius:4px;font-size:0.8rem;font-weight:700;">POPULAR</div>
                            <div style="font-weight:700;font-size:1.1rem;margin-bottom:0.5rem;color:var(--primary-brown);">SkyWing Standard</div>
                            <div style="font-size:0.9rem;color:#666;margin-bottom:1rem;">Most popular choice</div>
                            <ul style="list-style:none;padding:0;margin-bottom:1rem;font-size:0.9rem;">
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> Seat selection</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> 1 carry-on + 1 checked bag</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> Complimentary meal</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> Free seat upgrade</li>
                            </ul>
                            <div style="font-size:1.4rem;font-weight:700;color:var(--gold-accent);margin-bottom:1rem;" id="standardPrice">₱3,990</div>
                            <button class="btn btn-primary" style="width:100%;padding:0.75rem;" onclick="event.stopPropagation()">Select Standard</button>
                        </div>

                        <!-- Premium Bundle -->
                        <div class="fare-bundle" onclick="selectFareBundle('premium')" style="border:2px solid #999;border-radius:8px;padding:1.5rem;cursor:pointer;transition:all 0.3s;">
                            <div style="font-weight:700;font-size:1.1rem;margin-bottom:0.5rem;color:var(--primary-brown);">SkyWing Premium</div>
                            <div style="font-size:0.9rem;color:#666;margin-bottom:1rem;">Full premium experience</div>
                            <ul style="list-style:none;padding:0;margin-bottom:1rem;font-size:0.9rem;">
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> Priority boarding</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> 2 checked bags</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> Premium meal & drinks</li>
                                <li style="margin-bottom:0.5rem;"><span style="color:#51cf66;">✓</span> Lounge access</li>
                            </ul>
                            <div style="font-size:1.4rem;font-weight:700;color:var(--gold-accent);margin-bottom:1rem;" id="premiumPrice">₱5,990</div>
                            <button class="btn btn-primary" style="width:100%;padding:0.75rem;" onclick="event.stopPropagation()">Select Premium</button>
                        </div>
                    </div>

                    <div style="display:flex;gap:1rem;">
                        <button class="btn btn-secondary" style="flex:1;padding:0.75rem;" onclick="goBackToSearch()">Back</button>
                        <button class="btn btn-primary" style="flex:1;padding:0.75rem;" onclick="proceedToBookingForm()">Continue</button>
                    </div>
                </div>

                <!-- Enhanced Booking Form with Guest Details -->
                <div id="bookingFormCard" class="content-card">
                    <h3>Complete Your Booking</h3>
                    <form onsubmit="bookCustomerTicket(event)">
                        <input type="hidden" id="bookingFlightId" />
                        <input type="hidden" id="selectedFareBundle" />

                        <!-- Flight Info Summary -->
                        <div id="bookFlightInfo" style="background:#f0f8ff;padding:1.25rem;border-radius:8px;margin-bottom:2rem;border-left:4px solid var(--gold-accent);">
                            <div style="font-size:0.85rem;color:#666;margin-bottom:0.5rem;">SELECTED FLIGHT & BUNDLE</div>
                            <div style="font-weight:600;font-size:1rem;color:var(--dark-brown);margin-bottom:0.5rem;" id="bookFlightSummary">Select a flight from Search results.</div>
                            <div style="font-size:0.9rem;color:#666;" id="bookBundleSummary"></div>
                        </div>

                        <!-- Guest Details Section -->
                        <div style="background:#fff;padding:2rem;border:1px solid #ddd;border-radius:8px;margin-bottom:2rem;">
                            <h4 style="margin-bottom:1.5rem;color:var(--dark-brown);">Guest Details</h4>
                            
                            <!-- Passenger Info -->
                            <div style="margin-bottom:1.5rem;">
                                <label style="display:block;margin-bottom:0.5rem;font-weight:600;color:var(--dark-brown);">Name</label>
                                <p style="font-size:0.85rem;color:#666;margin-bottom:1rem;">Please provide the name as it appears in your ID or travel document.</p>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                                    <div class="input-group"><label style="font-size:0.9rem;">First Name</label><input type="text" id="bookingGuestFirstName" placeholder="Juan" required></div>
                                    <div class="input-group"><label style="font-size:0.9rem;">Last Name</label><input type="text" id="bookingGuestLastName" placeholder="Dela Cruz" required></div>
                                </div>
                            </div>

                            <!-- Departure Date -->
                            <div style="margin-bottom:1.5rem;">
                                <label style="display:block;margin-bottom:0.5rem;font-weight:600;color:var(--dark-brown);">Date of Departure</label>
                                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:0.5rem;">
                                    <div class="input-group"><label style="font-size:0.85rem;">Month</label><select id="depMonth" onchange="updateDepartureDate()">
                                        <option value="">Month</option>
                                        <option value="01">January</option><option value="02">February</option><option value="03">March</option>
                                        <option value="04">April</option><option value="05">May</option><option value="06">June</option>
                                        <option value="07">July</option><option value="08">August</option><option value="09">September</option>
                                        <option value="10">October</option><option value="11">November</option><option value="12">December</option>
                                    </select></div>
                                    <div class="input-group"><label style="font-size:0.85rem;">Day</label><select id="depDay" onchange="updateDepartureDate()">
                                        <option value="">Day</option>
                                    </select></div>
                                    <div class="input-group"><label style="font-size:0.85rem;">Year</label><select id="depYear" onchange="updateDepartureDate()">
                                        <option value="">Year</option>
                                        <option value="2026">2026</option><option value="2027">2027</option>
                                    </select></div>
                                </div>
                            </div>

                            <!-- Seat Preference -->
                            <div style="margin-bottom:1.5rem;">
                                <label style="display:block;margin-bottom:0.5rem;font-weight:600;color:var(--dark-brown);">Seat Preference</label>
                                <select id="seatPref" style="width:100%;padding:0.75rem;border:1px solid #ddd;border-radius:4px;font-size:1rem;">
                                    <option>Any</option>
                                    <option>Aisle</option>
                                    <option>Window</option>
                                </select>
                            </div>

                            <!-- Trip Type (Hidden - used for calculations) -->
                            <select id="bookingTripType" onchange="toggleBookingReturnDate(); updateBookingPrice();" style="display:none;">
                                <option value="one-way">One-way</option>
                                <option value="round-trip">Round-trip</option>
                            </select>

                            <!-- Return Date (if round-trip) -->
                            <div id="bookingReturnDateGroup" style="display:none;margin-bottom:1.5rem;">
                                <label style="display:block;margin-bottom:0.5rem;font-weight:600;color:var(--dark-brown);">Return Date</label>
                                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
                                    <div class="input-group"><label style="font-size:0.85rem;">Month</label><select id="retMonth" onchange="updateReturnDate()">
                                        <option value="">Month</option>
                                        <option value="01">January</option><option value="02">February</option><option value="03">March</option>
                                        <option value="04">April</option><option value="05">May</option><option value="06">June</option>
                                        <option value="07">July</option><option value="08">August</option><option value="09">September</option>
                                        <option value="10">October</option><option value="11">November</option><option value="12">December</option>
                                    </select></div>
                                    <div class="input-group"><label style="font-size:0.85rem;">Day</label><select id="retDay" onchange="updateReturnDate()">
                                        <option value="">Day</option>
                                    </select></div>
                                    <div class="input-group"><label style="font-size:0.85rem;">Year</label><select id="retYear" onchange="updateReturnDate()">
                                        <option value="">Year</option>
                                        <option value="2026">2026</option><option value="2027">2027</option>
                                    </select></div>
                                </div>
                            </div>

                            <!-- Passenger Count (hidden but needed) -->
                            <input type="hidden" id="bookingPassengers" value="1">

                            <!-- Guest Info Alert -->
                            <div style="background:#fff3cd;border:1px solid #ffc107;border-radius:4px;padding:1rem;margin-top:1.5rem;display:flex;gap:0.75rem;">
                                <div style="color:#ff6b6b;font-size:1.2rem;flex-shrink:0;">ℹ️</div>
                                <div style="font-size:0.9rem;color:#333;">
                                    <strong>Guest Booking Notice:</strong> You're booking without an account. We'll send your e-ticket and booking details to the email you provide below.
                                </div>
                            </div>

                            <!-- Newsletter Checkbox -->
                            <div style="margin-top:1.5rem;padding-top:1rem;border-top:1px solid #eee;">
                                <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;font-size:0.9rem;">
                                    <input type="checkbox" id="newsletterOptin" checked value="1" style="cursor:pointer;">
                                    <span id="newsletterText">Subscribe to our newsletter for special offers and travel deals</span>
                                </label>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div style="background:#fff;padding:2rem;border:1px solid #ddd;border-radius:8px;margin-bottom:2rem;">
                            <h4 style="margin-bottom:1.5rem;color:var(--dark-brown);">Contact Information</h4>
                            <p style="font-size:0.9rem;color:#666;margin-bottom:1.5rem;">We'll use this information to send your booking confirmation and updates. This field must be filled for online check-in and baggage handling.</p>

                            <!-- Contact Method Selection -->
                            <div class="input-group" style="margin-bottom:1.5rem;">
                                <label style="font-weight:600;margin-bottom:0.75rem;display:block;">Contact Method</label>
                                <div style="display:flex;gap:2rem;">
                                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                                        <input type="radio" name="contactMethod" value="email" checked style="cursor:pointer;">
                                        <span>Email</span>
                                    </label>
                                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                                        <input type="radio" name="contactMethod" value="phone" style="cursor:pointer;">
                                        <span>Phone Number</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Email Fields -->
                            <div id="emailContactFields">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
                                    <div class="input-group">
                                        <label style="font-size:0.9rem;font-weight:600;">Email Address</label>
                                        <input type="email" id="bookingGuestEmail" placeholder="your@email.com" required>
                                    </div>
                                    <div class="input-group">
                                        <label style="font-size:0.9rem;font-weight:600;">Confirm Email</label>
                                        <input type="email" id="bookingGuestEmailConfirm" placeholder="Confirm your email">
                                    </div>
                                </div>
                            </div>

                            <!-- Phone Fields (hidden by default) -->
                            <div id="phoneContactFields" style="display:none;">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
                                    <div class="input-group">
                                        <label style="font-size:0.9rem;font-weight:600;">Phone Number</label>
                                        <input type="tel" id="bookingGuestPhone" placeholder="+63 999 000 0000">
                                    </div>
                                    <div class="input-group">
                                        <label style="font-size:0.9rem;font-weight:600;">Confirm Phone</label>
                                        <input type="tel" id="bookingGuestPhoneConfirm" placeholder="Confirm your number">
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Method - GCash Only Notice -->
                            <div style="background:#e8f5e9;border:1px solid #4caf50;border-radius:4px;padding:1.25rem;margin-bottom:1.5rem;">
                                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
                                    <div style="font-size:2rem;">💳</div>
                                    <div>
                                        <div style="font-weight:600;color:#2e7d32;font-size:1.05rem;">Payment Method</div>
                                        <div style="font-size:0.9rem;color:#558b2f;">GCash Only</div>
                                    </div>
                                </div>
                                <div style="font-size:0.9rem;color:#333;line-height:1.5;">
                                    We accept <strong>GCash</strong> as our sole payment method. Complete your payment by sending the amount to the GCash number provided during checkout, or scan the QR code.
                                </div>
                            </div>
                            <input type="hidden" id="bookingPaymentMethod" value="GCash">

                            <!-- Privacy & Terms Agreement -->
                            <div style="background:#f5f5f5;padding:1rem;border-radius:4px;margin-bottom:1.5rem;">
                                <label style="display:flex;align-items:flex-start;gap:0.75rem;cursor:pointer;font-size:0.85rem;">
                                    <input type="checkbox" id="privacyAgree" required style="margin-top:0.25rem;cursor:pointer;">
                                    <span>I have read and understood the <a href="#" style="color:#d4a574;text-decoration:underline;">Privacy Policy</a>, <a href="#" style="color:#d4a574;text-decoration:underline;">Terms and Conditions</a>, and <a href="#" style="color:#d4a574;text-decoration:underline;">Disclaimer</a>, and I consent to the collection and sharing of my personal information to book this flight.</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Summary -->
                        <div style="background:linear-gradient(135deg,#fff8f0 0%,#fffbf5 100%);padding:2rem;border-radius:8px;border:2px solid var(--gold-accent);margin-bottom:2rem;">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <div style="font-size:0.9rem;color:#666;margin-bottom:0.25rem;">TOTAL AMOUNT</div>
                                    <div style="font-size:2rem;font-weight:900;color:var(--gold-accent);" id="bookingTotalPrice">₱0.00</div>
                                </div>
                                <button type="submit" class="btn-submit" style="padding:1rem 2.5rem;font-size:1.1rem;">Confirm Booking</button>
                            </div>
                        </div>

                        <!-- Info Text -->
                        <div style="font-size:0.85rem;color:#999;text-align:center;">
                            An e-ticket and booking confirmation will be sent to your registered email upon successful payment.
                        </div>
                    </form>
                </div>

                <!-- Booking Summary Card -->
                <div id="bookingSummaryCard" class="content-card" style="display:none;">
                    <!-- Step Progress Bar -->
                    <div style="background:#fff3cd;padding:2rem;border-radius:8px;margin-bottom:2rem;display:flex;justify-content:space-between;align-items:center;">
                        <div style="display:flex;gap:0;width:100%;">
                            <!-- Step 1: Select Flight -->
                            <div style="display:flex;flex-direction:column;align-items:center;flex:1;">
                                <div style="width:36px;height:36px;background:#ddd;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#666;margin-bottom:0.5rem;">1</div>
                                <div style="font-size:0.8rem;text-align:center;color:#666;">Select Flight</div>
                            </div>
                            <div style="flex:1;height:2px;background:#ddd;align-self:center;margin:0 1rem;"></div>

                            <!-- Step 2: Guest Details -->
                            <div style="display:flex;flex-direction:column;align-items:center;flex:1;">
                                <div style="width:36px;height:36px;background:#28a745;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;margin-bottom:0.5rem;">✓</div>
                                <div style="font-size:0.8rem;text-align:center;color:#28a745;font-weight:600;">Guest Details</div>
                            </div>
                            <div style="flex:1;height:2px;background:#ffc107;align-self:center;margin:0 1rem;"></div>

                            <!-- Step 3: Booking Summary -->
                            <div style="display:flex;flex-direction:column;align-items:center;flex:1;">
                                <div style="width:36px;height:36px;background:#ffc107;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;margin-bottom:0.5rem;">3</div>
                                <div style="font-size:0.8rem;text-align:center;color:#ffc107;font-weight:600;">Summary</div>
                            </div>
                            <div style="flex:1;height:2px;background:#ddd;align-self:center;margin:0 1rem;"></div>

                            <!-- Step 4: Payment -->
                            <div style="display:flex;flex-direction:column;align-items:center;flex:1;">
                                <div style="width:36px;height:36px;background:#ddd;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#666;margin-bottom:0.5rem;">4</div>
                                <div style="font-size:0.8rem;text-align:center;color:#666;">Payment</div>
                            </div>
                            <div style="flex:1;height:2px;background:#ddd;align-self:center;margin:0 1rem;"></div>

                            <!-- Step 5: Confirmation -->
                            <div style="display:flex;flex-direction:column;align-items:center;flex:1;">
                                <div style="width:36px;height:36px;background:#ddd;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#666;margin-bottom:0.5rem;">✓</div>
                                <div style="font-size:0.8rem;text-align:center;color:#666;">Confirmation</div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <h3 style="margin-bottom:1rem;color:var(--dark-brown);">Booking Summary</h3>
                    <p style="font-size:0.9rem;color:#666;margin-bottom:2rem;">Review your booking before proceeding to payment</p>

                    <!-- Outbound Flight -->
                    <div style="background:#f9f9f9;padding:1.5rem;border-radius:8px;margin-bottom:2rem;border-left:4px solid var(--gold-accent);">
                        <div style="font-weight:600;color:var(--dark-brown);margin-bottom:1rem;font-size:1.05rem;">CGY – MNL</div>
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;margin-bottom:1.5rem;">
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">DEPARTURE</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryOutboundDept">07:40 AM</div>
                            </div>
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">ARRIVAL</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryOutboundArr">09:25 AM</div>
                            </div>
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">DURATION</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryOutboundDur">1h 45m</div>
                            </div>
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">DATE</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryOutboundDate">26 Mar 2026</div>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:end;border-top:1px solid #ddd;padding-top:1rem;">
                            <div>
                                <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">PASSENGER</div>
                                <div style="font-weight:600;color:var(--dark-brown);" id="summaryPassengerName">—</div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">OUTBOUND PRICE</div>
                                <div style="font-size:1.3rem;font-weight:700;color:var(--gold-accent);" id="summaryOutboundPrice">₱8,093.40</div>
                            </div>
                        </div>
                    </div>

                    <!-- Return Flight (if round-trip) -->
                    <div id="summaryReturnFlightSection" style="display:none;background:#f9f9f9;padding:1.5rem;border-radius:8px;margin-bottom:2rem;border-left:4px solid var(--gold-accent);">
                        <div style="font-weight:600;color:var(--dark-brown);margin-bottom:1rem;font-size:1.05rem;">MNL – CGY</div>
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;margin-bottom:1.5rem;">
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">DEPARTURE</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryReturnDept">04:55 AM</div>
                            </div>
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">ARRIVAL</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryReturnArr">06:40 AM</div>
                            </div>
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">DURATION</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryReturnDur">1h 45m</div>
                            </div>
                            <div>
                                <div style="font-size:0.8rem;color:#666;margin-bottom:0.25rem;">DATE</div>
                                <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="summaryReturnDate">02 Apr 2026</div>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:end;border-top:1px solid #ddd;padding-top:1rem;">
                            <div>
                                <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">AIRCRAFT</div>
                                <div style="font-weight:600;color:var(--dark-brown);">RENIER RIVAS</div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">RETURN PRICE</div>
                                <div style="font-size:1.3rem;font-weight:700;color:var(--gold-accent);" id="summaryReturnPrice">₱5,032.40</div>
                            </div>
                        </div>
                    </div>

                    <!-- All Flights - Cost Breakdown -->
                    <div style="background:#f9f9f9;padding:1.5rem;border-radius:8px;margin-bottom:2rem;">
                        <div style="font-weight:600;color:var(--dark-brown);margin-bottom:1.5rem;font-size:1.05rem;">All Flights</div>
                        
                        <div style="margin-bottom:1rem;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:0.75rem;font-size:0.95rem;">
                                <span style="color:#666;"><span id="summaryPassengers">1</span> Passenger(s) × Base Fare</span>
                                <span style="font-weight:600;color:var(--dark-brown);" id="summarySubtotal1">₱ 8,093.40</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:0.75rem;font-size:0.95rem;">
                                <span style="color:#666;">Fare Bundle Surcharge</span>
                                <span style="font-weight:600;color:var(--dark-brown);" id="summaryBundleSurcharge">+ ₱ 1,000.00</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:1.5rem;font-size:0.95rem;border-bottom:1px solid #ddd;padding-bottom:1rem;">
                                <span style="color:#666;">All Flights Subtotal</span>
                                <span style="font-weight:600;color:var(--dark-brown);" id="summaryFlightsSubtotal">₱ 9,093.40</span>
                            </div>
                        </div>

                        <div style="margin-bottom:1rem;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:0.75rem;font-size:0.95rem;">
                                <span style="color:#666;">Taxes and Fees</span>
                                <span class="hidden" style="font-weight:600;color:var(--dark-brown);">
                                    <a href="#" style="color:#0066cc;font-size:0.85rem;">Show details</a>
                                </span>
                            </div>
                        </div>

                        <div style="background:#ffffcc;padding:1.25rem;border-radius:4px;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-weight:600;color:var(--dark-brown);font-size:1rem;">Total</span>
                            <span style="font-size:1.5rem;font-weight:700;color:var(--dark-brown);" id="summaryTotalAmount">₱ 13,125.80</span>
                        </div>

                        <!-- GCash Payment Information -->
                        <div style="background:linear-gradient(135deg,#e3f2fd 0%,#f3e5f5 100%);border:2px solid #2196f3;border-radius:8px;padding:2rem;margin-bottom:1.5rem;">
                            <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;">
                                <div style="font-size:2.5rem;">💳</div>
                                <div>
                                    <div style="font-weight:700;color:#0d47a1;font-size:1.2rem;">GCash Payment</div>
                                    <div style="font-size:0.9rem;color:#1565c0;">Send your payment using GCash</div>
                                </div>
                            </div>

                            <!-- GCash QR Code -->
                            <div style="background:white;padding:1.5rem;border-radius:8px;margin-bottom:1.5rem;text-align:center;">
                                <div style="font-size:0.85rem;color:#666;margin-bottom:1rem;font-weight:600;">SCAN QR CODE</div>
                                <!-- Placeholder for QR Code - In production, generate actual QR -->
                                <div style="width:100%;max-width:250px;height:250px;background:#f5f5f5;border:2px dashed #ccc;display:flex;align-items:center;justify-content:center;margin:0 auto;border-radius:8px;color:#999;font-weight:600;">
                                    QR CODE HERE
                                </div>
                            </div>

                            <!-- GCash Wallet Number -->
                            <div style="background:white;padding:1.5rem;border-radius:8px;border-left:4px solid #2196f3;">
                                <div style="font-size:0.85rem;color:#666;margin-bottom:0.5rem;font-weight:600;">GCash WALLET NUMBER</div>
                                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
                                    <div style="font-size:1.5rem;font-weight:700;color:#0d47a1;letter-spacing:2px;font-family:monospace;" id="gcashNumber">09708856182</div>
                                    <button type="button" onclick="copyGCashNumber()" style="padding:0.5rem 1rem;background:#2196f3;color:white;border:none;border-radius:4px;cursor:pointer;font-size:0.85rem;font-weight:600;">Copy</button>
                                </div>
                                <div style="font-size:0.85rem;color:#666;">
                                    <strong>Reference Name:</strong> SkyWing Airlines<br>
                                    <strong>Instructions:</strong> Open GCash app → Enter amount → Select merchant or use QR code → Complete payment
                                </div>
                            </div>

                            <!-- Payment Confirmation Note -->
                            <div style="background:#fff9c4;border:1px solid #fbc02d;border-radius:4px;padding:1rem;margin-top:1.5rem;font-size:0.9rem;">
                                <strong style="color:#f57f17;">⚠️ Important:</strong> After sending payment through GCash, take a screenshot of the transaction and you'll receive a booking confirmation within 1-2 hours.
                            </div>
                        </div>

                        <!-- Terms Agreement -->
                        <label style="display:flex;align-items:flex-start;gap:0.75rem;cursor:pointer;font-size:0.9rem;margin-bottom:1.5rem;">
                            <input type="checkbox" id="summaryTermsAgree" required style="margin-top:0.25rem;cursor:pointer;">
                            <span>By clicking 'Continue' I confirm that I have read, understood, and accept the <a href="#" style="color:#0066cc;text-decoration:underline;">Conditions of Carriage</a></span>
                        </label>
                    </div>

                    <!-- Navigation Buttons -->
                    <div style="display:flex;gap:1rem;">
                        <button class="btn btn-secondary" style="flex:1;padding:0.875rem;" onclick="goBackToGuestDetails()">Back</button>
                        <button class="btn btn-primary" style="flex:1;padding:0.875rem;" onclick="proceedToPayment()">Continue</button>
                    </div>
                </div>
            </div>
            <div id="customerMyBookingsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>My Bookings</h3>
                    <table id="customerBookingsTable">
                        <thead><tr><th>Booking ID</th><th>Flight</th><th>Date</th><th>Passengers</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div id="customerPaymentSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Payment</h3>
                    <div id="pendingPayments"></div>
                    <div id="paymentForm" class="hidden">
                        <div class="content-card">
                            <div id="paymentDetails" style="margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:2px solid var(--gold-accent);">
                                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;margin-bottom:1rem;">
                                    <div>
                                        <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">FLIGHT</div>
                                        <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="paymentFlightNumber">—</div>
                                    </div>
                                    <div>
                                        <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">PASSENGER</div>
                                        <div style="font-size:1.1rem;font-weight:600;color:var(--dark-brown);" id="paymentPassenger">—</div>
                                    </div>
                                    <div>
                                        <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">AMOUNT</div>
                                        <div style="font-size:1.3rem;font-weight:700;color:var(--gold-accent);" id="paymentAmount">₱0</div>
                                    </div>
                                    <div>
                                        <div style="font-size:0.85rem;color:#666;margin-bottom:0.25rem;">STATUS</div>
                                        <div style="font-size:1rem;font-weight:600;color:#f39c12;" id="paymentStatus">Pending</div>
                                    </div>
                                </div>
                            </div>
                            <form onsubmit="processPaymentForm(event)">
                                <div class="input-group"><label>Payment Method</label>
                                    <select id="paymentFormMethod" onchange="updatePaymentFormVisibility()">
                                        <option value="Card">Credit/Debit Card</option>
                                        <option value="GCash">GCash</option>
                                        <option value="PayMaya">PayMaya</option>
                                        <option value="Pay on Arrival">Pay on Arrival</option>
                                    </select>
                                </div>

                                <div id="cardFields">
                                    <div class="input-group"><label>Card Number</label><input type="text" id="cardNumber" placeholder="1234 5678 9012 3456"></div>
                                    <div class="input-group"><label>Expiry (MM/YY)</label><input type="text" id="cardExpiry" placeholder="MM/YY"></div>
                                    <div class="input-group"><label>CVC</label><input type="text" id="cardCVC" placeholder="123"></div>
                                </div>

                                <div id="walletFields" class="hidden">
                                    <div style="background:#f5f5f5;padding:1rem;border-radius:8px;margin-bottom:1rem;">
                                        <div style="font-weight:600;margin-bottom:0.5rem;color:var(--dark-brown);">Send Payment To:</div>
                                        <div style="font-size:1.2rem;font-weight:700;color:var(--gold-accent);letter-spacing:2px;" id="walletNumber">09708856182</div>
                                    </div>
                                    <div class="input-group"><label>Transaction Reference</label><input type="text" id="txRef" placeholder="Enter GCash/PayMaya reference number"></div>
                                    <div class="input-group"><label>Upload Receipt (Optional)</label><input type="file" id="receiptFile" accept="image/*" style="padding:0.5rem;"></div>
                                </div>

                                <input type="hidden" id="payBookingId">
                                <div style="display:flex;gap:10px;align-items:center;margin-top:1.5rem;">
                                    <button type="submit" class="btn-submit" id="btnPayNow" style="flex:1;">Process Payment</button>
                                    <button type="button" class="btn btn-secondary hidden" id="btnMarkPaid" onclick="markPaymentReceived(document.getElementById('payBookingId').value)" style="flex:1;">Mark as Paid</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <h3 style="margin-bottom:0.5rem;">Transaction History</h3>
                    <div id="transactionHistory" style="margin-top:0.5rem;"></div>
                </div>
            </div>
            <div id="customerETicketsSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>E-Tickets</h3>
                    <div id="eticketsList"></div>
                </div>
            </div>
            <div id="customerBookingHistorySection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>Booking History</h3>
                    <div class="booking-tabs">
                        <button class="tab-btn active" onclick="switchBookingTab('active')">Active Bookings</button>
                        <button class="tab-btn" onclick="switchBookingTab('cancelled')">Cancelled Bookings</button>
                    </div>
                    <div id="activeBookingsList" class="booking-tab-content"></div>
                    <div id="cancelledBookingsList" class="booking-tab-content hidden"></div>
                </div>
            </div>
            <div id="customerProfileSection" class="dashboard-section hidden">
                <div class="content-card">
                    <h3>My Profile</h3>
                    <form onsubmit="saveProfile(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Full Name</label><input type="text" id="custName" required></div>
                            <div class="input-group"><label>Email</label><input type="email" id="custEmail" required></div>
                            <div class="input-group"><label>Phone</label><input type="text" id="custPhone" required></div>
                        </div>
                        <button type="submit" class="btn-submit">Save Profile</button>
                    </form>
                </div>

                <div class="content-card">
                    <h3>Change Password</h3>
                    <form onsubmit="changePassword(event)">
                        <div class="form-grid">
                            <div class="input-group"><label>Current Password</label><input type="password" id="currentPassword" placeholder="Enter your current password" required></div>
                            <div class="input-group"><label>New Password</label><input type="password" id="newPassword" placeholder="Enter your new password" required></div>
                            <div class="input-group"><label>Confirm New Password</label><input type="password" id="confirmNewPassword" placeholder="Confirm your new password" required></div>
                        </div>
                        <button type="submit" class="btn-submit">Update Password</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- Modals -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <h2 class="modal-header">Login to SkyWing</h2>
            <form onsubmit="handleLogin(event)">
                <div class="input-group"><label>Email</label><input id="loginEmail" type="email" placeholder="Enter your email" required></div>
                <div class="input-group"><label>Password</label><input id="loginPassword" type="password" placeholder="Enter your password" required></div>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeModal('loginModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Login</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="registerModal">
        <div class="modal-content">
            <h2 class="modal-header">Create Account</h2>
            <form onsubmit="handleRegister(event)">
                <div class="input-group"><label>Full Name</label><input type="text" id="registerName" placeholder="Enter your full name" required></div>
                <div class="input-group"><label>Email</label><input type="email" id="registerEmail" placeholder="Enter your email" required></div>
                <div class="input-group"><label>Phone Number</label><input type="tel" id="registerPhone" placeholder="Enter your phone number" required></div>
                <div class="input-group"><label>Password</label><input type="password" id="registerPassword" placeholder="Create a password" required></div>
                <div class="input-group"><label>Confirm Password</label><input type="password" id="registerConfirmPassword" placeholder="Confirm your password" required></div>
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeModal('registerModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Register</button>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js?v={{ time() }}" defer></script>
</body>
</html>