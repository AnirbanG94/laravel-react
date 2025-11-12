<!DOCTYPE html>
<html>

<head>
    <title>Laravel AJAX Example</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <h2>Add Booklet</h2>
    <div class="max-w-md mx-auto mt-10 space-y-4">
        <input type="text" id="title" placeholder="Title"
            class="w-full border border-gray-300 rounded-md px-3 py-2 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="text" id="author" placeholder="Author"
            class="w-full border border-gray-300 rounded-md px-3 py-2 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="date" id="publication_date" placeholder="Pub Date"
            class="w-full border border-gray-300 rounded-md px-3 py-2 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="number" id="no_of_pages" placeholder="No Of Pages"
            class="w-full border border-gray-300 rounded-md px-3 py-2 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="text" id="topic" placeholder="Topic"
            class="w-full border border-gray-300 rounded-md px-3 py-2 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <input type="text" id="description" placeholder="Description"
            class="w-full border border-gray-300 rounded-md px-3 py-2 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400">

        <!-- Button -->
        <button id="saveBooklet" class="w-full bg-blue-500 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-600 transition duration-300">
            Submit
        </button>
    </div>



    <hr>
    
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Booklets List</h1>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 uppercase text-sm">
                        <th class="py-3 px-4 text-left">Author</th>
                        <th class="py-3 px-4 text-left">Title</th>
                        <th class="py-3 px-4 text-left">Publication Date</th>
                    </tr>
                </thead>
                <tbody id="bookletList" class="divide-y divide-gray-200">
                    <!-- Rows will be injected here by JS -->
                </tbody>
            </table>
        </div>
    </div>



    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // CREATE
        $('#saveBooklet').click(function() {
            let title = $('#title').val();
            let author = $('#author').val();
            let publication_date = $('#publication_date').val();
            let no_of_pages = $('#no_of_pages').val();
            let topic = $('#topic').val();
            let description = $('#description').val();

            $.ajax({
                url: '/booklet/store',
                type: 'POST',
                data: {
                    title: title,
                    author: author,
                    publication_date: publication_date,
                    no_of_pages: no_of_pages,
                    topic: topic,
                    description: description
                },
                success: function(response) {
                    alert('Booklet added successfully');
                    loadBooklets();
                }
            });
        });

        // READ
        function loadBooklets() {
            $.get('/booklets', function(data) {
                $('#bookletList').empty();

                $.each(data, function(i, booklet) {
                    $('#bookletList').append(`
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="py-2 px-4">${booklet.author}</td>
                    <td class="py-2 px-4">${booklet.title}</td>
                    <td class="py-2 px-4">${booklet.publication_date}</td>
                </tr>
            `);
                });
            });
        }



        $(document).ready(function() {
            loadBooklets();
        });
    </script>
</body>

</html>