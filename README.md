# 🎫 TicketBoxX – Realtime Event Ticketing System

TicketBoxX is a full-stack event ticketing platform built with **Laravel**, focusing on **realtime seat selection**, **secure online payment**, and **QR-based check-in**.

---

## 🚀 Key Features

### 🔐 Realtime Seat Holding & Auto Release
- Seats are temporarily locked when users select tickets
- Automatically released in realtime if:
  - Payment times out
  - User abandons checkout
- Seat availability is synchronized across all clients using **Laravel Reverb (Broadcasting)**

---

### 💳 Online Payment Integration
- Integrated with **VNPay**
- Secure payment flow with server-side validation
- Handles success, failure, and timeout scenarios

---

### 🎟 Automatic Ticket Delivery
- Automatically generates **PDF tickets** with embedded **QR codes**
- Sends ticket PDF via **email** immediately after successful payment
- Each ticket contains a unique QR code for secure check-in

---

### 📱 Realtime QR Code Check-in
- Staff can scan QR codes using mobile devices
- Prevents duplicate or invalid check-ins
- Check-in status updates instantly in the admin dashboard

---

### 📊 Realtime Admin Dashboard
- Live metrics:
  - Total revenue
  - Tickets sold
  - Check-in count
- Realtime updates via **WebSockets**
- Revenue & order trends visualized using **Chart.js**

---

### 👥 Role-Based Access Control
- Admin & Staff roles
- Middleware-based authorization
- Secure access to sensitive routes and actions

---

## 🧠 System Architecture

| Layer | Technology |
|------|-----------|
| Backend | Laravel 12, PHP |
| Frontend | Blade, TailwindCSS, Vue.js |
| Database | MySQL |
| Realtime | Laravel Reverb, Pusher, Echo |
| Charts | Chart.js |
| QR Code | html5-qrcode |
| Payment | VNPay |

---

## 📦 Installation (Local)

```bash
git clone git@github.com:Jos-Dat/TicketBoxX.git
cd TicketBoxX
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
