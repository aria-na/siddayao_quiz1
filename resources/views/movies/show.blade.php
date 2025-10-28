<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }}</title>
    
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <div class="container mx-auto p-4" style="max-width: 800px;">
        
        <div class="bg-white p-6 rounded-lg shadow-md">

            <h1 class="text-3xl font-bold mb-2">{{ $movie->title }}</h1>
            
            <p class="text-xl text-yellow-500 mb-4">
                @for ($i = 0; $i < $movie->rating; $i++)
                    &#9733; @endfor
                @for ($i = $movie->rating; $i < 5; $i++)
                    &#9734; @endfor
            </p>
            
            <div class="text-gray-800">
                <p class="font-semibold">Review:</p>
                <p class="whitespace-pre-wrap">{{ $movie->review }}</p>
            </div>
            
            <small class="block text-gray-500 mt-4">
                Created: {{ $movie->created_at->format('M d, Y') }}
            </small>

        </div>

       <div class="mt-4 flex space-x-2">
            
            <a href="/movies/{{ $movie->id }}/edit" 
               class="bg-yellow-500 text-white px-4 py-2 rounded shadow hover:bg-yellow-600">
               Edit
            </a>
            
            <form action="/movies/{{ $movie->id }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this review?');">
                @csrf
                @method('DELETE')
                
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded shadow hover:bg-red-600">
                    Delete
                </button>
            </form>

        </div>
        
        <a href="/movies" class="inline-block mt-4 text-blue-500 hover:underline">Back to Full List</a>
    </div>

</body>
</html>