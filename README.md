# ClipFlow - Zero-Touch Barbershop Management

ClipFlow is an admin-less barbershop management system designed specifically for the Indonesian market. It eliminates the need for a physical cashier or admin operator by enabling barbers to trigger payments via their smartphones. All appointment status transitions are strictly webhook-driven through the Midtrans QRIS payment gateway, ensuring zero manual overrides.

## Immutable Business Rules

1. **Working Hours:** All barbers share the exact same hours: 08:00–20:00 daily (12 available 1-hour slots per barber per day). There is no per-barber schedule configuration.
2. **Time Slot Unit:** All slots are strict 1-hour units (08:00, 09:00, 10:00, etc.). No fractional or custom durations.
3. **Services:** Three fixed services exist at launch, each taking exactly 1 hour: Haircut, Coloring, and Down Perm.
4. **Multi-Service Auto-Booking:** Customers selecting multiple services will automatically book consecutive slots based on a single chosen start time.
5. **Consecutive Slot Visibility:** If a multi-service booking requires N consecutive slots, the system only displays candidate start times where ALL N slots are fully available.
6. **Same-Day Repeat Bookings:** Allowed. The system blocks same-slot conflicts but allows the same customer email to book multiple separate appointments on the same day.
7. **No Mid-Session Edit:** Service scope is fixed at booking creation. No "add service" flow exists post-booking.
8. **Zero-Touch Status:** The `paid` status is ONLY set by a validated Midtrans webhook. There are no admin panel overrides, manual triggers, or backdoors.
9. **Booking Window:** Customers may only book within a 7-day rolling window from today (today through today+6).
10. **Grouped Booking Cancellation:** If a customer cancels a multi-service grouped booking, all rows sharing that `group_id` are cancelled simultaneously. Partial cancellation is impossible.

## User Roles & Access

### 1. Customer (No Account / Guest)
- **Identifier:** Name + Email + WhatsApp Number (E.164 format).
- **Can:** Browse services and barbers, book single or multi-service appointments, and view/cancel their booking via a generated Booking ID.
- **Cannot:** Log in, create an account, modify a booking after creation, or add services post-booking.

### 2. Barber (Authenticated via Breeze)
- **Interface:** Mobile-first, strict 2-page system.
- **Page 1 - Dashboard:** Displays total booked customers for today and a list of today's upcoming appointments.
- **Page 2 - Schedule:** Google Calendar-style week view (FullCalendar.js). Tapping any booked slot opens the payment action sheet (Midtrans QRIS). For multi-service bookings, tapping any consecutive cell triggers payment for the entire combined group. Cancelled bookings disappear from the grid entirely.
- **Cannot:** View other barbers' schedules, access analytics, or manually set appointment statuses.

### 3. Owner / Admin (Authenticated via Breeze)
- **Role:** Purely monitoring; not an operations role.
- **Can:** View analytics (revenue, customer counts, paid vs cancelled), view all barbers' schedules, view the cancelled bookings log (which is hidden from barbers), and create/delete barber accounts.

## Tech Stack

- **Backend:** Laravel 11 
  - **Architecture:** Strict Service Pattern. ALL business logic lives in Service classes (e.g., `AppointmentService`, `PaymentService`). Controllers are thin HTTP adapters.
- **Frontend:** Tailwind CSS, Livewire 3, FullCalendar.js, Alpine.js.
- **Auth:** Laravel Breeze (Role middleware restricts Barber and Owner routes).
- **Realtime:** Laravel Reverb (WebSockets). Broadcasts `AppointmentPaid` and `AppointmentCancelled` events to instantly update open barber dashboards.
- **Payment Gateway:** Midtrans Core API (QRIS channel).
- **Database:** MySQL with UUID primary keys.

## Core Security Implementations

1. **Webhook Signature Validation (Critical):** All Midtrans webhooks validate `hash_equals` using `sha512` on `order_id + status_code + gross_amount + server_key` before any database queries execute. The webhook route always returns HTTP 200 to prevent endless Midtrans retries, even on signature mismatch.
2. **Race Condition Prevention:** Slot availability checks and appointment row creations are strictly wrapped inside a `DB::transaction()` utilizing pessimistic locking (`lockForUpdate()`).
3. **Strict Validation:** Form requests enforce E.164 WhatsApp numbers, 7-day rolling windows, and exact top-of-the-hour start times.

---
*Developed strictly according to the ClipFlow Mission Constraints.*
