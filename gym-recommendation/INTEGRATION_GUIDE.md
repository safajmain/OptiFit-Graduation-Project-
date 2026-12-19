# OptiFit Gym Recommendation Integration

## Architecture

The Laravel Smart Assistant is the application entry point. It loads the
logged-in user's preferences and the currently approved gyms from the Laravel
database, maps them to JSON, and calls the Python recommendation API. The
Python service does not connect to or modify the database.

Start Flask from `gym-recommendation`:

```bash
python -m pip install -r requirements.txt
python api.py
```

Configure Laravel's `.env`:

```dotenv
GYM_RECOMMENDATION_URL=http://127.0.0.1:5001
GYM_RECOMMENDATION_TIMEOUT=90
GYM_RECOMMENDATION_TOKEN=
```

Set the same token in the Python service process environment; it does not read
Laravel's `.env` file. The service URL can be changed when the applications run
on different hosts. The Flask development server is intended for local
development, not public production deployment.

## Laravel-to-API mapping

Laravel sends only gyms whose `verification_status` is `approved`.

| Laravel data | API field |
| --- | --- |
| `gyms.gym_id`, `gym_name` | `id`, `name` |
| `city`, `area`, `address` | Same names; used for preferred-area matching |
| Gym activity names | `activities` |
| Gym facility names | `facilities` |
| `latitude`, `longitude` | Same names |
| Lowest membership `price_jod` | `minimum_price_jod` |
| `gym_working_hours.day_of_week`, `open_time`, `close_time` | `opening_hours[day].open`, `opening_hours[day].close` |
| User preferred activities/facilities | `preferred_activities`, `preferred_facilities` |
| `user_preferences.location`, `max_budget` | `preferred_location`, `max_budget_jod` |
| `user_available_times` rows | `available_times[day].start`, `available_times[day].end` |
| Optional selected map coordinates | `location.latitude`, `location.longitude` |

When coordinates are selected, Laravel sets a 5 km maximum distance and
requires gyms to satisfy that distance. Without selected coordinates, distance
is not treated as a preference.

## API

### `GET /health`

Returns the service status:

```json
{
  "service": "OptiFit Gym Recommendation API",
  "status": "ok"
}
```

### `POST /recommend`

The request contains `user` and `gyms` JSON objects. The API response contains
the total number evaluated, all gyms in `ranked_gyms` order, eligible
recommendations, and other gyms with their eligibility or verification status.
Each result includes `id`, `name`, `distance_km`, per-criterion `scores`,
`final_score`, `coverage`, `reasons`, `missing_data`, `status`, and
`constraint_reasons`.

The API ranks every approved gym. The Smart Assistant highlights the highest
eligible result and displays up to two eligible alternatives in rank order.
If the Python API cannot be reached, the Smart Assistant returns an explicit
service-unavailable error instead of silently using a different scoring
algorithm.

## Scoring

Base weights are activities 35%, facilities 25%, distance 25%, and opening
hours 15%. Preferred area and budget add 10% each when supplied. The engine
normalizes the active weights to produce a 0-100 score. Unknown data is
reported as missing and does not receive points.

Distance uses straight-line Haversine distance. Opening-hour matching supports
same-day time ranges. The engine reports mandatory facility and maximum
distance constraints separately from the numerical score.
