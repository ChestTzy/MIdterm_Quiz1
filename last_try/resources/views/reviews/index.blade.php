<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Movie Reviews</title>
<style>
 
        body { font-family: sans-serif; margin: 2rem; background-color: #f9f9f9; }
 
        h1 { margin-bottom: 1rem; }
 
        a { text-decoration: none; color: #007bff; }
 
        .container { max-width: 800px; margin: auto; }
 
        .review-card {
 
            background: #fff;
 
            border: 1px solid #ddd;
 
            padding: 1.5rem;
 
            margin-bottom: 1.5rem;
 
            border-radius: 8px;
 
        }
 
        .review-card h2 { margin-top: 0; }
 
        .stars { color: #f9c700; font-size: 1.5rem; }
 
        .review-meta { font-size: 0.9rem; color: #777; margin-bottom: 1rem; }
 
        .review-content { line-height: 1.6; }
 
        .add-new-btn {
 
            display: inline-block;
 
            background: #28a745;
 
            color: #fff;
 
            padding: 0.75rem 1.5rem;
 
            border-radius: 5px;
 
            margin-bottom: 2rem;
 
            text-decoration: none;
 
            font-weight: bold;
 
        }
</style>
</head>
<body>
<div class="container">
<h1>All Movie Reviews</h1>
 
        <a href="{{ route('reviews.create') }}" class="add-new-btn">Add New Review</a>
 
        @if ($reviews->isEmpty())
<p>No reviews yet. Be the first to add one!</p>
 
        @else
 
            @foreach ($reviews as $review)
<div class="review-card">
<h2>{{ $review->movie_title }}</h2>
<div class="stars">
 
                        @for ($i = 0; $i < $review->star_rating; $i++)
<span>&#9733;</span> @endfor
 
                        @for ($i = $review->star_rating; $i < 5; $i++)
<span>&#9734;</span> @endfor
</div>
 
                    <p class="review-meta">
 
                        Reviewed on: {{ $review->created_at->format('M d, Y') }}
</p>
 
                    <div class="review-content">
<p>{{ $review->review_content }}</p>
</div>
 
                    </div>
 
            @endforeach
 
        @endif
</div>
</body>
</html>