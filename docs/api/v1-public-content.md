# Public Website API, Version 1

These read-only endpoints provide content for the public website. They are available without back-office authentication and are rate-limited to 60 requests per minute. Only content with a public status is returned: Active for sliders, services, FAQs, and packages; Published for blogs and galleries.

## Endpoints

| Resource | List | Detail |
| --- | --- | --- |
| Sliders | `GET /api/v1/sliders` | `GET /api/v1/sliders/{ulid}` |
| Services | `GET /api/v1/services` | `GET /api/v1/services/{ulid}` |
| Blogs | `GET /api/v1/blogs` | `GET /api/v1/blogs/{ulid}` |
| FAQs | `GET /api/v1/faqs` | `GET /api/v1/faqs/{ulid}` |
| Galleries | `GET /api/v1/galleries` | `GET /api/v1/galleries/{ulid}` |
| Packages | `GET /api/v1/packages` | `GET /api/v1/packages/{ulid}` |
| Reviews | `GET /api/v1/reviews` | `GET /api/v1/reviews/{ulid}` |

List endpoints are paginated. `per_page` defaults to 15 and accepts values from 1 to 100. Laravel's `page` parameter selects the page.

```http
GET /api/v1/blogs?per_page=10&page=2
Accept: application/json
```

## Response format

Collections use the same success, data, links, and meta envelope:

```json
{
  "success": true,
  "data": [],
  "links": {},
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 0
  }
}
```

Detail endpoints return `success` and one resource under `data`. Resource IDs are ULIDs. Image fields contain absolute URLs.

## Resource fields

- **Slider:** `id`, `title`, `description`, `image_url`
- **Service:** `id`, `name`, `description`, `price`, `unit`
- **Blog:** `id`, `title`, `description`, `image_url`, `created_at`
- **FAQ:** `id`, `question`, `answer`
- **Gallery:** `id`, `title`, `description`, `images[]` (`id`, `title`, `url`), `created_at`
- **Package:** `id`, `name`, `description`, `price`, `discount`, `items[]` (`type`, `id`, `name`, `quantity`, `unit_price`, `subtotal`)
- **Review:** `id`, `customer_name`, `event` (`id`, `name`, `event_number`, `start_date`, `end_date`), `rating`, `message`, `created_at`
