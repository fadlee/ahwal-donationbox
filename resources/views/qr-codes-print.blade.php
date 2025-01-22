<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print QR Codes</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <style>
        @media print {
            @page {
                margin: 0.5cm;
            }
            body {
                margin: 0;
                padding: 0;
            }
            .nav-bar {
                display: none;
            }
        }
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .nav-bar {
            background-color: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
        }
        .nav-container {
            max-width: 210mm;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .nav-actions {
            display: flex;
            gap: 0.5rem;
        }
        .nav-button {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid #e5e7eb;
            background-color: white;
            color: #374151;
            transition: all 150ms ease-in-out;
        }
        .nav-button:hover {
            background-color: #f9fafb;
            border-color: #d1d5db;
        }
        .nav-button svg {
            width: 1.25rem;
            height: 1.25rem;
            margin-right: 0.5rem;
        }
        .print-button {
            background-color: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        .print-button:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        .download-button {
            background-color: #059669;
            color: white;
            border-color: #059669;
        }
        .download-button:hover {
            background-color: #047857;
            border-color: #047857;
        }
        .container {
            max-width: 210mm; /* A4 width */
            margin: 0 auto;
            padding: 1rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .qr-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            border: 1px solid #ddd;
            text-align: center;
            break-inside: avoid;
        }
        .qr-item img {
            width: 150px;
            height: 150px;
            margin-bottom: 0.5rem;
        }
        .qr-code {
            font-size: 0.875rem;
            font-family: monospace;
        }
    </style>
    <script>
        async function downloadQRCodes() {
            const zip = new JSZip();
            const images = document.querySelectorAll('.qr-item img');
            const codes = document.querySelectorAll('.qr-code');

            // Create a folder in the zip for the QR codes
            const folder = zip.folder("qr-codes");

            try {
                // Convert each image to blob and add to zip
                for (let i = 0; i < images.length; i++) {
                    const img = images[i];
                    const code = codes[i].textContent;

                    // Fetch the image as blob
                    const response = await fetch(img.src);
                    const blob = await response.blob();

                    // Add to zip with the code as filename
                    folder.file(`${code}.svg`, blob);
                }

                // Generate and download the zip
                const content = await zip.generateAsync({type: "blob"});
                saveAs(content, "qr-codes.zip");

            } catch (error) {
                console.error("Error downloading QR codes:", error);
                alert("Failed to download QR codes. Please try again.");
            }
        }

        window.addEventListener('load', function() {
            const images = document.querySelectorAll('img');
            let loadedImages = 0;

            function tryPrint() {
                loadedImages++;
                if (loadedImages === images.length) {
                    // Images loaded
                }
            }

            if (images.length === 0) {
                // No images
            } else {
                images.forEach(img => {
                    if (img.complete) {
                        tryPrint();
                    } else {
                        img.addEventListener('load', tryPrint);
                        img.addEventListener('error', tryPrint);
                    }
                });
            }
        });
    </script>
</head>
<body>
    <div class="nav-bar">
        <div class="nav-container">
            <button onclick="window.history.back()" class="nav-button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back
            </button>
            <div class="nav-actions">
                <button onclick="downloadQRCodes()" class="nav-button download-button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Download QR Codes
                </button>
                <button onclick="window.print()" class="nav-button print-button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                    </svg>
                    Print QR Codes
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="grid">
            @foreach($qrcodes as $code)
                <div class="qr-item">
                    <img src="{{ route('qr.generate', $code) }}" alt="QR Code {{ $code }}">
                    <div class="qr-code">{{ $code }}</div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
