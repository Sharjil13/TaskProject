TaskProject Documentation (Tasks 1–4)
====================================

Tech
----
- Laravel project (routes defined in `routes/api.php`)
- Services in `app/Services`


How to run
----------
1) Install dependencies
   - composer install

2) Configure environment
   - Copy `.env.example` to `.env`
   - Set database credentials in `.env`

3) Generate app key
   - php artisan key:generate

4) Run migrations
   - php artisan migrate

5) Start server
   - php artisan serve

Base URL (default):
- http://127.0.0.1:8000

All endpoints below are under `/api/...` (because they are in `routes/api.php`).


Task 1: Simple REST API (Products)
---------------------------------
Routes (see `routes/api.php`):
- GET    /api/products
- POST   /api/products
- DELETE /api/products/{id}

Important note about fields:
- The current implementation uses `title` and `description`.
- The original requirement mentions `name`, `price`, `description`, but `price`/`name` are not present in the current migration/model.

Database schema (migration `database/migrations/2026_04_14_064015_create_products_table.php`):
- title (string)
- description (text)

Validation (request `app/Http/Requests/ProductCreate.php`):
- title: required
- description: required

Response shape (resource `app/Http/Resources/ProductResource.php`):
{
  "id": <int>,
  "title": <string>,
  "description": <string>
}

### 1) Create a product
Endpoint:
- POST /api/products

JSON body example:
{
  "title": "Sample product",
  "description": "This is a sample description"
}

Example curl:
curl -X POST "http://127.0.0.1:8000/api/products" ^
  -H "Content-Type: application/json" ^
  -d "{\"title\":\"Sample product\",\"description\":\"This is a sample description\"}"

Response:
- Returns a `ProductResource` JSON object (id/title/description).

### 2) List products (pagination enabled)
Endpoint:
- GET /api/products

Implementation:
- Uses pagination: `paginate(10)`

Example curl:
curl "http://127.0.0.1:8000/api/products"

Response:
- Laravel resource collection pagination format, including:
  - data: array of products
  - links/meta (pagination info)

### 3) Delete a product
Endpoint:
- DELETE /api/products/{id}

Example curl:
curl -X DELETE "http://127.0.0.1:8000/api/products/1"

Response:
{
  "message": "Product deleted successfully"
}


Task 2: Consume External API (JSONPlaceholder Posts)
---------------------------------------------------
Route:
- GET /api/task2

What it does (service `app/Services/ProductServices.php` method `process`):
- Fetches first 10 posts from:
  - https://jsonplaceholder.typicode.com/posts?_limit=10
- Returns only: id, title, body

Optional search:
- Query param: `search`
- Filters by post title (case-insensitive substring match)

Examples:
- Get first 10 posts:
  curl "http://127.0.0.1:8000/api/task2"

- Search by title (example: "qui"):
  curl "http://127.0.0.1:8000/api/task2?search=qui"

Response example (array):
[
  {
    "id": 1,
    "title": "...",
    "body": "..."
  }
]


Task 3: Basic Web Scraping (quotes.toscrape.com)
------------------------------------------------
Route:
- GET /api/task3

What it does (service `app/Services/Task3Service.php`):
- Scrapes quotes from `http://quotes.toscrape.com/`
- Extracts:
  - quote text
  - author name
- Returns an array of objects:
  [
    { "text": "…", "author": "…" },
    ...
  ]

Bonus: scrape multiple pages
- Query param: `search`
- Interpreted as an integer page count (1..N)
- Example:
  - `/api/task3?search=3` scrapes pages 1, 2, and 3

Examples:
- Single page (home):
  curl "http://127.0.0.1:8000/api/task3"

- Multiple pages:
  curl "http://127.0.0.1:8000/api/task3?search=3"


Task 4: HTTP Request with Custom Headers (+ retry)
--------------------------------------------------
Route:
- GET /api/task4

What it does (controller `app/Http/Controllers/Task3Controller.php` method `fetchApi`):
- Sends GET request to:
  - https://jsonplaceholder.typicode.com/posts
- Custom headers:
  - User-Agent: MyCustomAgent/1.0
  - Accept: application/json
- Retry logic:
  - retries 3 times, 1000ms delay

Response:
{
  "status": <http_status_code>,
  "data": <json_response_array>
}

Example:
curl "http://127.0.0.1:8000/api/task4"

