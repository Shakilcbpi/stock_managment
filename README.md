# Product Order Task

This is a simple implementation of a product ordering system using Laravel. I focused on handling stock consistency so that two people can't buy the last item at the same time.

### How I handled the Stock:
Instead of just checking the stock in PHP, I used a conditional database update:
`->where('stock_qty', '>=', $quantity)->decrement('stock_qty', $quantity);`
This ensures that the stock won't go below zero even if multiple requests hit at once. I also wrapped the whole thing in a DB Transaction for safety.

### Setup:
1. Run `composer install`
2. Create your `.env` and set DB credentials
3. Run `php artisan db:seed --class=ProductSeeder` (I added some dummy products in the seeder)
4. Run `php artisan serve`
5. Use postman for the route of (place-order)  

### API Info:
Send a POST request to `/place-order/{id}/{qty}` with `customer_name`.
 
