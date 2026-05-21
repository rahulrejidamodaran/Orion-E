<!DOCTYPE html>
<html>
<head>
    <!-- Your CSS and other head content -->
</head>
<body>
    <div class="rating" data-product-id="1">
        <div class="user-rating">
            <span>Rate this product:</span>
            <span class="stars">
                <span class="star" data-rating="1">☆</span>
                <span class="star" data-rating="2">☆</span>
                <span class="star" data-rating="3">☆</span>
                <span class="star" data-rating="4">☆</span>
                <span class="star" data-rating="5">☆</span>
            </span>
        </div>
        <div class="average-rating">
            <span>Average Rating: <span id="average-rating">0</span></span>
        </div>
        <div class="user-ratings">
            <h3>Other Ratings:</h3>
            <ul id="user-ratings">
                <!-- User ratings will be displayed here -->
            </ul>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ratingContainer = document.querySelector('.rating');
            const stars = ratingContainer.querySelectorAll('.star');
            const productId = ratingContainer.getAttribute('data-product-id');
            const averageRating = document.getElementById('average-rating');
            const userRatings = document.getElementById('user-ratings');

            stars.forEach((star) => {
                star.addEventListener('click', () => {
                    const rating = star.getAttribute('data-rating');
                    rateProduct(productId, rating);
                });
            });

            function rateProduct(productId, rating) {
                // Send the rating to the server (e.g., via AJAX) and handle the response
                // You'll need to implement the server-side logic in PHP (explained below)
                // After receiving a response, update the average and display the user ratings.
            }

            function updateUI(average, ratings) {
                averageRating.textContent = average.toFixed(2);
                userRatings.innerHTML = ratings;
            }
        });
    </script>
</body>
</html>