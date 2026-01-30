# 🎫 EventTix API (High-Concurrency Ticketing System)

A secure RESTful API for event ticketing management, designed to handle high-concurrency transaction scenarios. This system implements **Database Transactions** and **Pessimistic Locking** to prevent race conditions (double booking) during ticket purchases.

## 🚀 Key Technical Features

### 🛡️ Concurrency & Integrity
* **Race Condition Handling**: Uses `lockForUpdate()` (Pessimistic Locking) to ensure ticket quota is atomic. Prevents overselling when multiple users try to buy the last ticket simultaneously.
* **Atomic Transactions**: Utilizing `DB::transaction` ensures that order creation and quota deduction happen as a single unit of work.
* **Exception Handling**: Custom try-catch blocks to convert server-side exceptions into readable HTTP 400 responses.

### 👮‍♂️ Security & Validation
* **IDOR Protection**: Validates ownership before updating events. Organizers cannot modify events they don't own.
* **Business Logic Validation**:
    * Prevents Organizers from purchasing their own tickets.
    * Strict quota validation before processing payment.

### 🏗️ Architecture
* **Service Pattern**: Business logic is decoupled from Controllers.
* **API Resources**: Structured JSON responses with conditional relationship loading (`whenLoaded`).

## 🛠️ Tech Stack
* **Framework**: Laravel 12
* **Database**: MySQL (InnoDB Engine required for Row Locking)
* **Tools**: Postman

## 🧪 Key Endpoints

### 🎟️ Transactions (The Core Feature)
* `POST /api/transactions`
    * **Logic**: Locks the event row -> Checks Quota -> Deducts Quota -> Creates Transaction -> Commits.
    * **Payload**: `{ "event_id": 1, "quantity": 2 }`

### 🎸 Events
* `GET /api/events` (Organizer: View own events)
* `GET /api/events/all` (Attendee: View available events)
* `POST /api/events` (Organizer: Create event)
* `PUT /api/events/{id}` (Organizer: Update event with ownership check)

---
**Created by [Naufal Fadhil Rizqi]**