<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Reviews</title>
    
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Movie Reviews</h1>

        <a href="/movies/create" class="bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600 mb-4 inline-block">
            Add New Movie Review
        </a>

        <div class="my-4 p-4 bg-white rounded-lg shadow">
        <span class="font-semibold">Sort by:</span>
        
        <a href="/movies?sort=created_at&order=desc" 
        class="ml-2 {{ $sortColumn == 'created_at' && $sortOrder == 'desc' ? 'font-bold text-blue-600' : 'text-blue-500' }} hover:underline">
        Date (Newest)
        </a>
        
        <a href="/movies?sort=created_at&order=asc" 
        class="ml-2 {{ $sortColumn == 'created_at' && $sortOrder == 'asc' ? 'font-bold text-blue-600' : 'text-blue-500' }} hover:underline">
        Date (Oldest)
        </a>
        
        <a href="/movies?sort=rating&order=desc" 
        class="ml-2 {{ $sortColumn == 'rating' && $sortOrder == 'desc' ? 'font-bold text-blue-600' : 'text-blue-500' }} hover:underline">
        Rating (Highest)
        </a>
        
        <a href="/movies?sort=rating&order=asc" 
        class="ml-2 {{ $sortColumn == 'rating' && $sortOrder == 'asc' ? 'font-bold text-blue-600' : 'text-blue-500' }} hover:underline">
        Rating (Lowest)
        </a>

    </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            @foreach ($movies as $movie)
                
                <div class="bg-white p-4 rounded-lg shadow">
                    
                    <h2 class="text-xl font-semibold mb-2">{{ $movie->title }}</h2>
                    <p class="text-gray-600">Rating: {{ $movie->rating }} / 5</p>
                    
                    <p class="text-gray-800 mt-2">
                        {{ Str::limit($movie->review, 100) }}
                    </p>
                    
                    <br>
                    
                    <a href="/movies/{{ $movie->id }}" class="text-blue-500 hover:underline">
                        View Full Review
                    </a>

                </div>
            @endforeach

        </div>
    </div>

</body>
</html>