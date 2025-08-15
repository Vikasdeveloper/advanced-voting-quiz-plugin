# Advanced Voting/Quiz Plugin

A powerful and flexible WordPress plugin for creating quizzes, polls, and live voting with leaderboards.

## Features
- Create unlimited quiz questions
- Multiple choices per question
- AJAX-based voting
- Live results display
- REST API endpoints for results and leaderboards

## Installation
1. Download or clone this repository into your `wp-content/plugins/` directory.
2. Activate the plugin from the WordPress admin panel.
3. Create questions in **Quiz Questions**.
4. Add `[avq_quiz id=POST_ID]` shortcode to any post/page.

## Environment Variables
In your `.env` file, set payment gateway keys if required:
```
PAYMENT_GATEWAY=stripe   # Example: stripe, paypal
PAYMENT_KEY=your_api_key
PAYMENT_SECRET=your_api_secret
```

## License
This project is open-source and available under the MIT License (LICENSE).
