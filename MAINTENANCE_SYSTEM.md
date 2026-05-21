# 🔧 Aircraft Maintenance System - Complete

## ✈️ What's New

Your airline system now automatically manages aircraft availability:

- **Default**: All flights are available every day (if scheduled)
- **Under Repair**: Aircraft marked for maintenance are automatically hidden
- **Customer View**: Only sees flights with available aircraft
- **Admin View**: Can mark aircraft as "Under Maintenance" with reason

## 📍 How It Works

### For Customers
1. Search for flights normally
2. Only flights with **available (not under maintenance)** aircraft appear
3. If they see no flights, it's because all aircraft are under repair
4. Simple and seamless - no need to understand backend

### For Admins
**In Admin Dashboard → Aircraft Details:**

**Available Aircraft Status:**
- Shows ✓ AVAILABLE badge (green)
- Click "Start Maintenance" button

**Under Maintenance Status:**
- Shows 🔧 MAINTENANCE badge (red)
- Shows repair reason
- Click "End Maintenance" button to bring back online

## 🔄 Booking Flow with Maintenance

```
Customer searches for flights
       ↓
API filters out aircraft under maintenance
       ↓
Only available flights returned
       ↓
Customer books flight
       ↓
✅ Success - Aircraft is operational
```

## 💾 Database Changes

New columns on `aircraft` table:
- `is_under_maintenance` (boolean) - TRUE = unavailable
- `maintenance_reason` (string) - Why it's being repaired
- `maintenance_start` (timestamp) - When maintenance started
- `maintenance_end` (timestamp) - When maintenance completed

## 🛠️ Admin Features

### Starting Maintenance
1. Go to Admin Dashboard
2. Click "Aircraft Details"
3. Click "Start Maintenance" on any aircraft
4. Enter reason (e.g., "Engine check", "Tire replacement")
5. Aircraft immediately goes offline
6. All its flights disappear from customer search

### Ending Maintenance
1. Same location as above
2. Click "End Maintenance" button
3. Aircraft is now operational again
4. Flights reappear in customer search

## 📊 Example Scenarios

**Scenario 1: Boeing 737-800 needs tire replacement**
1. Admin: Clicks "Start Maintenance" on Boeing 737-800
2. Enters: "Tire replacement"
3. Status changes to 🔧 MAINTENANCE
4. Result: All flights using Boeing 737-800 disappear from customer search

**Scenario 2: Maintenance complete**
1. Admin: Clicks "End Maintenance"
2. Status changes to ✓ AVAILABLE
3. Result: All flights using that aircraft reappear for booking

**Scenario 3: Customer tries to book**
1. Searches: Manila → Cebu, March 25
2. Gets results: Only flights with available aircraft
3. Sees: SW101 (Airbus A320), SW103 (Boeing 777)
4. Does NOT see: SW105 (Boeing 737 - currently under maintenance)

## 🎯 Key Features

✅ **Automatic Filtering** - No manual need to hide individual flights
✅ **Simple Admin Controls** - One click to toggle maintenance
✅ **Transparency** - Shows maintenance reason for records
✅ **Date Tracking** - Logs when maintenance started/ended
✅ **Zero Customer Impact** - Customers only see bookable flights

## 🚀 Usage Tips

**For Daily Operations:**
- Check aircraft maintenance status each morning
- Update maintenance status as repairs are completed
- Customers automatically see updated availability

**For Scheduling:**
- Mark aircraft for maintenance during low-traffic periods
- Provide maintenance reason for staff coordination
- Automatically restores flights when brought back online

**For Planning:**
- View which aircraft are currently under maintenance
- Check maintenance start/end dates in database
- Schedule future maintenance during planned downtime

---

**Reference**: Similar to Cebu Pacific's fleet management system
- Real-time aircraft availability tracking
- Automatic flight filtering based on aircraft status
- Quick maintenance toggle for admin users
