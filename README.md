# IMS Finance Mini Web App

A simple finance installment web application developed for **technical test submission** in the **finance / banking IT developer role**.

This project simulates vehicle financing contracts, installment schedules, payment confirmations, and overdue penalty reporting.

---

## Project Overview

This application is designed to simulate a mini finance system commonly used in leasing / banking companies.

Main business flow:

- Create financing simulation
- Generate installment schedule automatically
- Track payment status
- Calculate overdue penalties
- Display dashboard summary
- View client payment detail

---

## Key Features

### Dashboard
- Total contract
- Total outstanding
- Total installment
- Client list
- Detail & delete actions

### Simulation Module
- Input OTR
- Down payment percentage
- Tenor
- Auto interest calculation
- Auto monthly installment

### Schedule Module
- Installment detail per client
- Payment confirmation
- PAID / UNPAID status
- Clean payment modal UI

### Report Module
- Late payment report
- Dynamic penalty calculation
- Client filter
- Date filter
- Only unpaid installments shown

---

## Business Logic

### Interest Rate
| Tenor | Interest |
|---|---:|
| < 12 months | 12% |
| 12–24 months | 14% |
| > 24 months | 16.5% |

### Penalty Formula
```text
Penalty = Installment × 0.1% × Late Days
```

---

## Tech Stack

- PHP Native
- MySQL
- Bootstrap 5
- Laragon
- JavaScript Modal Confirmation

---

## Screenshots

### Dashboard
![Dashboard](assets/screenshots/Dashboard.png)

### Installment Schedule
![Schedule](assets/screenshots/Simulation.png)

### Report
![Report](assets/screenshots/Report.png)


## Folder Structure

```bash
finance_app/
│
├── config.php
├── dashboard.php
├── index.php
├── process.php
├── schedule.php
├── report.php
├── pay_installment.php
├── delete_client.php
├── assets/screenshot
└── README.md
```

**Panji**  
Technical Test Submission  
IT Developer – Finance / Banking