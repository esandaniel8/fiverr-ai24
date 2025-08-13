<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiverr Gig Creation AI Tool</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-center mb-8">Fiverr Gig Creation AI Tool</h1>

        <!-- Input Form -->
        <div id="input-form" class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-2xl font-semibold mb-4">Enter Your Samples</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="gig-titles" class="block text-sm font-medium text-gray-700">Sample Gig Titles (at least 5, one per line)</label>
                    <textarea id="gig-titles" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>
                <div>
                    <label for="gig-descriptions" class="block text-sm font-medium text-gray-700">Sample Gig Descriptions (at least 5, one per line)</label>
                    <textarea id="gig-descriptions" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>
                <div>
                    <label for="service-names" class="block text-sm font-medium text-gray-700">Sample Service Names (at least 5, one per line)</label>
                    <textarea id="service-names" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>
            </div>
            <div class="mt-6 flex space-x-4">
                <button id="generate-btn" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Generate Gig Content (10 Credits)
                </button>
                <button id="clear-btn" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Clear Fields
                </button>
            </div>
        </div>

        <!-- Loading Spinner -->
        <div id="loading-spinner" class="hidden text-center my-8">
            <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-current border-r-transparent align-[-0.125em] motion-reduce:animate-[spin_1.5s_linear_infinite]" role="status">
                <span class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">Loading...</span>
            </div>
            <p class="mt-2">Generating content, please wait...</p>
        </div>

        <!-- Result Preview -->
        <div id="result-preview" class="hidden bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-2xl font-semibold mb-4">Generated Content</h2>
            <pre id="json-output" class="bg-gray-200 p-4 rounded-md overflow-x-auto"></pre>
        </div>

        <!-- Stylish text box -->
        <div id="stylish-text-box" class="hidden bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold mb-4">Generated Content (Easy to Copy)</h2>
            <div id="stylish-output" class="space-y-4"></div>
        </div>

        <!-- Score Dashboard -->
        <div id="score-dashboard" class="hidden bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold mb-4">Content Scores</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div id="seo-score"></div>
                <div id="attractiveness-score"></div>
                <div id="conversion-score"></div>
            </div>
        </div>

    </div>

</body>
</html>
