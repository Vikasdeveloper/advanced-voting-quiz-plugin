Advanced Voting & Quiz Plugin
=================================

Drop this folder into your WordPress plugins directory and activate.

- Shortcode: [avq_quiz id=POST_ID] where POST_ID is the quiz_question post ID.
- Admin: Add new Quiz Questions via 'Quiz Questions' CPT. Configure choices, end time, and hide flag.
- AJAX voting via admin-ajax (secure with nonce).
- REST endpoints: /wp-json/quiz/v1/results/{id} and /wp-json/quiz/v1/leaderboard
- Stores votes in table wp_avq_votes (created on activation).
