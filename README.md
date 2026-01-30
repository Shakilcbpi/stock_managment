# Order Processing & Inventory Management Task

A simple Laravel-based API to handle product ordering with atomic inventory updates to prevent race conditions during high traffic.

## Features
- **Atomic Stock Update:** Ensures stock consistency during concurrent requests.
- **Database Transactions:** Guarantees data integrity between order creation and stock decrement.
- **Error Handling:** Proper validation and exception handling for out-of-stock scenarios.

## Technical Approach
In this project, I implemented a conditional update mechanism for inventory management. Instead of simple row fetching and updating, I used:
- `DB::beginTransaction()` to ensure atomicity.
- Conditional `decrement` queries to prevent negative stock without explicit pessimistic locking, making it more performant for mid-level traffic.

## Requirements
- PHP 8.1+
- Composer
- MySQL/PostgreSQL

## Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd <project-folder-name>
