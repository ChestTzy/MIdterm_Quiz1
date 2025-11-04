<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Movie Review</title>
<style>
        body { font-family: sans-serif; margin: 2rem; }
        div { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.25rem; }
        input[type="text"], textarea, select { width: 300px; padding: 0.5rem; }
        .error { color: red; font-size: 0.8rem; }
</style>
</head>
<body>
<h1>Add New Movie Review</h1>
 
    @if ($errors->any())
<div class="error">
<strong>Whoops! Something went wrong.</strong>
<ul>
                @foreach ($errors->all() as $error)
<li>{{ $error }}</li>
                @endforeach
</ul>
</div>
    @endif
 
    <form action="{{ route('reviews.store') }}" method="POST">
        @csrf
 
        <div>
<label for="movie_title">Movie Title:</label>
<input type="text" id="movie_title" name="movie_title" value="{{ old('movie_title') }}">
</div>
 
        <div>
<label for="star_rating">Star Rating (1-5):</label>
<select id="star_rating" name="star_rating">
<option value="">Select a rating</option>
<option value="1" {{ old('star_rating') == '1' ? 'selected' : '' }}>1 Star</option>
<option value="2" {{ old('star_rating') == '2' ? 'selected' : '' }}>2 Stars</option>
<option value="3" {{ old('star_rating') == '3' ? 'selected' : '' }}>3 Stars</option>
<option value="4" {{ old('star_rating') == '4' ? 'selected' : '' }}>4 Stars</option>
<option value="5" {{ old('star_rating') == '5' ? 'selected' : '' }}>5 Stars</option>
</select>
</div>
 
        <div>
<label for="review_content">Review Content:</label>
<textarea id="review_content" name="review_content" rows="5">{{ old('review_content') }}</textarea>
</div>
 
        <div>
<button type="submit">Save Review</button>
</div>
</form>
</body>
</html>
 