<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Movie Review</title>
    
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <div class="container mx-auto p-4" style="max-width: 600px;">
        
        <div class="bg-white p-6 rounded-lg shadow-md">

            <h1 class="text-2xl font-bold mb-4">Add a New Movie Review</h1>

            <form action="/movies" method="POST">
                @csrf 

                <div class="mb-4">
                    <label for="title" class="block text-gray-700 font-semibold mb-2">Movie Title:</label>
                    <input type="text" id="title" name="title" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="mb-4">
                    <label for="rating" class="block text-gray-700 font-semibold mb-2">Rating (1-5):</label>
                    <select name="rating" id="rating" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Choose a rating</option>
                        <option value="1">1 Star</option>
                        <option value="2">2 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="5">5 Stars</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="review" class="block text-gray-700 font-semibold mb-2">Review:</label>
                    <textarea name="review" id="review" rows="5" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600">
                        Save Review
                    </button>
                </div>
            </form>
        
        </div>

        <a href="/movies" class="inline-block mt-4 text-blue-500 hover:underline">Back to list</a>
    </div>

</body>
</html>