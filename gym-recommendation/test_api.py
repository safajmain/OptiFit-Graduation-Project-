import os
import unittest
from unittest.mock import patch

from api import app


class RecommendationApiTest(unittest.TestCase):
    def setUp(self):
        self.client = app.test_client()

    def test_health_is_public(self):
        with patch.dict(os.environ, {"GYM_RECOMMENDATION_TOKEN": ""}):
            response = self.client.get("/health")

        self.assertEqual(response.status_code, 200)
        self.assertEqual(response.get_json(), {
            "status": "ok",
            "service": "OptiFit Gym Recommendation API"
        })

    def test_recommend_requires_the_configured_token(self):
        with patch.dict(os.environ, {"GYM_RECOMMENDATION_TOKEN": "test-token"}):
            response = self.client.post("/recommend", json={})

        self.assertEqual(response.status_code, 401)
        self.assertEqual(response.get_json(), {"error": "Unauthorized."})

    def test_recommend_fails_closed_when_token_is_not_configured(self):
        with patch.dict(os.environ, {"GYM_RECOMMENDATION_TOKEN": ""}):
            response = self.client.post("/recommend", json={})

        self.assertEqual(response.status_code, 503)

    def test_authenticated_request_returns_ranked_recommendations(self):
        payload = {
            "user": {
                "preferred_activities": ["Yoga"],
                "preferred_facilities": ["Pool"],
                "preferred_location": "Amman",
                "max_budget_jod": 50,
                "required_facilities": [],
                "location": {},
                "max_distance_km": None,
                "require_max_distance": False,
                "available_times": {}
            },
            "gyms": [{
                "id": 17,
                "name": "OptiFit Gym",
                "city": "Amman",
                "area": "Abdali",
                "address": "Amman",
                "activities": ["Yoga"],
                "facilities": ["Pool"],
                "latitude": None,
                "longitude": None,
                "minimum_price_jod": 30,
                "opening_hours": {}
            }]
        }

        with patch.dict(os.environ, {"GYM_RECOMMENDATION_TOKEN": "test-token"}):
            response = self.client.post(
                "/recommend",
                json=payload,
                headers={"X-Internal-Token": "test-token"}
            )

        self.assertEqual(response.status_code, 200)
        self.assertEqual(response.get_json()["ranked_gyms"][0]["id"], 17)
        self.assertEqual(response.get_json()["recommendations"][0]["status"], "eligible")
        self.assertEqual(response.get_json()["other_gyms"], [])

    def test_authenticated_invalid_payload_returns_a_client_error(self):
        with patch.dict(os.environ, {"GYM_RECOMMENDATION_TOKEN": "test-token"}):
            response = self.client.post(
                "/recommend",
                json={"user": [], "gyms": []},
                headers={"X-Internal-Token": "test-token"}
            )

        self.assertEqual(response.status_code, 400)


if __name__ == "__main__":
    unittest.main()
