# ✈️ SkyWing Airlines - System Upgrade Complete

## 🎉 New Features Implemented

### 1. **One-Way & Round-Trip Flights**
- Customers can now select their preferred trip type:
  - **One-way**: Standard single direction flight
  - **Round-trip**: 2x the price of one-way (includes return)

### 2. **Date-Based Flight Search**
- Search flights by specific departure date
- For round-trip bookings, select return date
- Return date automatically set to be after departure date

### 3. **Guest Booking (No Registration Required)**
- Customers can book flights WITHOUT creating an account
- Just provide:
  - Passenger name
  - Email address
  - Phone number
  - Flight & payment details

## 📍 Where to Find New Features

### Landing Page (Hero Search)
```
- Trip Type selector (dropdown)
- Departure Date picker
- Return Date picker (shows only for round-trip)
- Passengers selector
```

### Customer Dashboard → Search Flights
```
- From/To city inputs
- Trip Type selector
- Departure & Return dates
- Passenger count
```

### Customer Dashboard → Book Ticket
```
- Trip Type selection
- Departure & Return dates
- Seat preference
- **NEW**: Email field (for guests)
- **NEW**: Phone field (for guests)
- Live Price Calculation (updates as you change passengers/trip type)
```

## 💾 Database Changes

New columns added to `bookings` table:
- `trip_type` (enum: 'one-way', 'round-trip')
- `return_date` (nullable date)
- `guest_email` (nullable)
- `guest_phone` (nullable)
- `departure_date` (nullable)

## 🔄 API Updates

### Public Endpoints (No Auth Required)
```
POST /api/bookings - Create booking (authenticated or guest)
POST /api/flights/search - Search flights by date, city, trip type
```

### Request Example
```json
{
  "flight_id": 1,
  "passenger_name": "Juan dela Cruz",
  "num_passengers": 2,
  "trip_type": "round-trip",
  "departure_date": "2026-03-15",
  "return_date": "2026-03-20",
  "seat_preference": "Window",
  "payment_method": "GCash",
  "guest_email": "juan@example.com",
  "guest_phone": "+639123456789"
}
```

## 💰 Pricing Logic

**One-Way Flight:**
- Price = Flight Base Price × Number of Passengers
- Example: ₱2,990 × 2 passengers = ₱5,980

**Round-Trip Flight:**
- Price = Flight Base Price × Number of Passengers × 2
- Example: ₱2,990 × 2 passengers × 2 = ₱11,960

The frontend now displays a live price preview as users select trip type and passenger count!

## ✅ Testing Checklist

- [x] Migrations applied successfully
- [x] Trip type selector available
- [x] Return date shows/hides based on trip type
- [x] Guest booking form has email & phone fields
- [x] Price calculation updates in real-time
- [x] Authenticated users can book
- [x] Guest users can book without login
- [x] Search filters by date correctly
- [x] Round-trip price is doubled

## 🚀 Usage Example

**For a Guest User:**
1. Go to landing page
2. Select "Round-trip" trip type
3. Enter departure & return dates
4. Click "Search Flights"
5. Click "Book Now" on a flight
6. Fill in: Name, Passengers, Dates, Email, Phone
7. Price updates automatically
8. Click "Confirm Booking"
9. Proceed to payment

**For Registered User:**
1. Login to dashboard
2. Go to "Search Flights"
3. Select trip type and dates
4. Click "Search"
5. Click "Book" on desired flight
6. Name is auto-filled from profile
7. Select trip type, dates, preferences
8. Click "Confirm Booking"
9. Complete payment

---

**Reference Airline**: Cebu Pacific model
- Multiple trip types supported
- Flexible date selection
- Guest checkout option
- Quick booking process
