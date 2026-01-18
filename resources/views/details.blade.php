{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Details of Voter</title>
    <style>
        /* General Reset and Container Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 800px; /* Max width for a clean look on desktops */
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        /* Header Styling */
        .header {
            padding: 15px 20px;
            background-color: #e0f7fa; /* Light blue/cyan for header background */
            font-size: 1.2em;
            font-weight: bold;
            color: #333;
            border-bottom: 1px solid #ddd;
        }

        /* Table/Detail Styling */
        .details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table tr {
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }

        .details-table tr:last-child {
            border-bottom: none;
        }

        .details-table th, .details-table td {
            padding: 12px 20px;
            text-align: left;
            vertical-align: middle;
        }

        /* Styling for the label column */
        .details-table th {
            width: 50%;
            background-color: #f8fbff; /* Very light blue background for labels */
            color: #333;
            font-weight: normal;
            font-size: 0.95em;
        }

        /* Styling for the data column */
        .details-table td {
            width: 50%;
            color: #000;
            font-size: 1em;
            /* Flex container for the data cells to handle multi-line content */
            display: flex;
            flex-direction: column;
            line-height: 1.4;
        }

        /* Separate styling for the primary language data */
        .details-table td .data-primary {
            font-weight: bold;
        }

        /* Styling for specific rows (like the one in the image) */
        .row-data-multiple th {
            padding-top: 15px; /* Extra padding for the top row to look like the image */
        }

        /* Button Group Styling */
        .button-group {
            width: 100%;
            max-width: 800px;
            display: flex;
            justify-content: flex-end; /* Align buttons to the right */
            gap: 15px;
            padding: 0 0 20px;
        }

        .button-group button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }

        .button-group #backButton {
            background-color: #6c757d; /* Gray color */
            color: white;
        }

        .button-group #backButton:hover {
            background-color: #5a6268;
        }

        .button-group #downloadButton {
            background-color: #007bff; /* Blue color */
            color: white;
        }

        .button-group #downloadButton:hover {
            background-color: #0056b3;
        }

        /* --- Responsiveness: Stack labels and data on small screens --- */
        @media (max-width: 600px) {
            .container {
                border-radius: 0; /* Remove border-radius on very small screens for better edge-to-edge look */
            }

            .details-table {
                display: block;
            }

            .details-table tr {
                display: flex;
                flex-direction: column;
                padding: 5px 0;
            }

            .details-table th, .details-table td {
                width: 100%;
                display: block;
                padding: 8px 20px;
            }

            .details-table th {
                background-color: transparent; /* Remove background on label for mobile */
                font-weight: bold;
                border-bottom: none;
            }

            .details-table td {
                padding-top: 0;
                padding-bottom: 12px;
                border-bottom: 1px solid #eee;
            }

            .button-group {
                justify-content: space-around; /* Center or space buttons on mobile */
                padding: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            मतदाता का विवरण / Details of Voter
        </div>

        <table class="details-table">
            <tr>
                <th>नाम/Name</th>
                <td>
                    <span class="data-primary">{{ $name }}</span>
                </td>
            </tr>

            {{-- <tr>
                <th>उपनाम/Last Name</th>
                <td>
                    <span class="data-primary">HOSSAIN</span>
                </td>
            </tr> --}}

            {{-- <tr>
                <th>रिश्तेदार का नाम/Relative's First Name</th>
                <td>
                    <span class="data-primary">{{ $fname }}</span>
                </td>
            </tr>

            {{-- <tr>
                <th>रिश्तेदार का उपनाम/Relative's Last Name</th>
                <td>
                    <span class="data-primary">HOSSAIN</span>
                    <span>होसेन</span>
                </td>
            </tr> --}}

            {{-- <tr>
                <th>उम्र/Age</th>
                <td><span class="data-primary">{{ $age }}</span></td>
            </tr>

            <tr>
                <th>लिंग/Gender</th>
                <td><span class="data-primary">{{ $gender }}</span></td>
            </tr>

            <tr>
                <th>ईपीआई संख्या/EPIC No</th>
                <td><span class="data-primary">{{ $epic }}</span></td>
            </tr>

            <tr>
                <th>राज्य/State</th>
                <td><span class="data-primary">{{ $state }}</span></td>
            </tr>

            <tr>
                <th>ज़िला/District</th>
                <td><span class="data-primary">{{ $dist }}</span></td>
            </tr>

            <tr>
                <th class="row-data-multiple">
                    संसदीय निर्वाचन क्षेत्र/Parliamentary Constituency
                </th>
                <td><span class="data-primary">{{ $parla }}</span></td>
            </tr>

            <tr>
                <th class="row-data-multiple">
                    मतदान की तारीख/Polling Date
                </th>
                <td><span class="data-primary">{{ $current }}</span></td>
            </tr>
        </table>
    </div>

    <div class="button-group">
        <a id="backButton" class="btn btn-secondary" onclick="func()">Back</a>
        <a class="btn btn-primary" href="">Download</a>
    </div>
<script>
    function func(){
        window.location.href = "{{ route('sd') }}";
    }
</script>
</body>
</html>  --}} 


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Voter's Service Portal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-color: #f5f6fa;
      font-family: 'Segoe UI', sans-serif;
    }
    table {
      border-collapse: collapse;
      width: 100%;
    }
    td {
      border: 1px solid #d1d5db;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header class="bg-white shadow-md">
    <div class="max-w-5xl mx-auto flex flex-col md:flex-row justify-between items-center p-4">
      <div class="flex items-center space-x-3">
        <img src="{{ asset('images/eci.png') }}" alt="ECI Logo" class="w-10 h-10">
        <div>
          <h1 class="text-lg font-semibold text-gray-800">Election Commission of India</h1>
        </div>
      </div>

      <div class="text-center mt-3 md:mt-0">
        <h1 class="text-lg font-semibold text-gray-800">VOTERS' SERVICE PORTAL</h1>
      </div>
    </div>
  </header>

  <!-- Home link -->
  <div class="max-w-5xl mx-auto mt-4 px-4">
    <a href="{{ route('home') }}" class="text-blue-600 underline text-sm hover:text-blue-800">&larr; Home</a>
  </div>

  <!-- Main Content -->
  <main class="max-w-5xl mx-auto mt-4 bg-white shadow-lg rounded-md overflow-hidden border border-gray-300">
    <div class="p-4 border-b bg-gray-50">
      <h3 class="text-lg font-semibold text-gray-800">Details of Voter</h3>
    </div>

    <div class="overflow-x-auto">
      <table class="text-sm md:text-base">
        <tbody>
          <tr class="border-b">
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3 w-1/2">Voter Name</td>
            <td class="px-4 py-3">{{ $name }}</td>
          </tr>
          <tr class="border-b">
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Relative's Name</td>
            <td class="px-4 py-3">{{ $fname }}</td>
          </tr>
          <tr class="border-b">
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Age</td>
            <td class="px-4 py-3">{{ $age }}</td>
          </tr>
            <tr class="border-b">
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Date Of Birth</td>
            <td class="px-4 py-3">{{ $dob }}</td>
          </tr>
          <tr class="border-b">
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Gender</td>
            <td class="px-4 py-3">{{ $gender }}</td>
          </tr>
            <tr class="border-b">
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Moblie No</td>
            <td class="px-4 py-3">{{ $tel }}</td>
          </tr>
          <tr>
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">EPIC No</td>
            <td class="px-4 py-3">{{ $epic }}</td>
          </tr>
           <tr>
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">State</td>
            <td class="px-4 py-3">{{ $state }}</td>
          </tr>
         <tr>
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">District</td>
            <td class="px-4 py-3">{{ $dist }}</td>
          </tr>
          <tr>
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Parlamentary Constituency</td>
            <td class="px-4 py-3">{{ $parla }}</td>
          </tr>
          <tr>
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Assembly Constituency</td>
            <td class="px-4 py-3">{{ $local }}</td>
          </tr>
            <tr class="border-b">
            <td class="bg-blue-100 font-medium text-gray-800 px-4 py-3">Current Status</td>
            <td class="px-4 py-3">{{ $current }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Footer -->
  <footer class="text-center text-sm text-gray-600 mt-6 mb-4">
    © Election Commission of India
  </footer>

</body>
</html>
