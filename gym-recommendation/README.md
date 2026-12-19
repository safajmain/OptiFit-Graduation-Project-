# OptiFit Gym Recommendation System

The recommendation engine ranks approved gyms from the Laravel application
using a user's saved activities, facilities, location, budget, optional
coordinates, and available training times. Laravel sends the current database
records to the Python API; gym data is not copied into a separate dataset.
There is no bundled demo gym list: every recommendation uses the approved
gyms currently stored in Laravel.

## Recommendation criteria

The engine scores activities (35%), facilities (25%), distance (25%), and
opening-hour overlap (15%). When a preferred area or budget is provided, those
criteria are also considered (10% each); active weights are normalized to a
score out of 100. Missing information is reported rather than treated as a
match.

Only gyms with `verification_status = approved` are sent by Laravel. The API
returns eligible recommendations in rank order, plus ineligible or unverified
gyms separately.

## Run the API

From this directory, install the dependency and start the development server:

```bash
python -m pip install -r requirements.txt
python api.py
```

The local API listens on `http://127.0.0.1:5001`. It provides `GET /health`
and `POST /recommend`. Run Laravel and this API together to get recommendations
from the live gym records.

## Laravel configuration

Set these variables in the Laravel `.env` file:

```dotenv
GYM_RECOMMENDATION_URL=http://127.0.0.1:5001
GYM_RECOMMENDATION_TIMEOUT=90
GYM_RECOMMENDATION_TOKEN=
```

Set the same token in the Python service process environment. The Python
service does not read Laravel's `.env` file. Start the Python API before
opening the Laravel Smart Assistant page. The Laravel adapter maps activities,
facilities, memberships, working hours,
coordinates, and approved gym records to the API request format. The adapter
also sends the user's saved activity/facility preferences, available times,
preferred area, budget, and optional selected map coordinates.

See [INTEGRATION_GUIDE.md](INTEGRATION_GUIDE.md) for field mappings and API
details.

## Files

- `main.py`: scoring and ranking engine.
- `api.py`: Flask JSON API.
- `requirements.txt`: API dependency.
