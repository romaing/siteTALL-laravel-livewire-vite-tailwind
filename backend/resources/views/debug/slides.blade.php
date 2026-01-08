<!DOCTYPE html>
<html>
<head>
    <title>Debug Slides</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="p-8">
    <h1 class="text-2xl font-bold mb-4">Debug Slides</h1>

    <!-- Test rapide vanilla drag -->
    <div id="test-list" class="space-y-2 mb-8 p-4 border rounded">
        <h3 class="font-bold mb-2">Test Vanilla Drag:</h3>
        <div class="slide-item p-4 bg-blue-100 border rounded" data-id="1">
            Item 1 <span class="drag-handle ml-2 cursor-move text-blue-600">⠿</span>
        </div>
        <div class="slide-item p-4 bg-green-100 border rounded" data-id="2">
            Item 2 <span class="drag-handle ml-2 cursor-move text-green-600">⠿</span>
        </div>
        <div class="slide-item p-4 bg-red-100 border rounded" data-id="3">
            Item 3 <span class="drag-handle ml-2 cursor-move text-red-600">⠿</span>
        </div>
    </div>

    <livewire:admin-slides />

    @livewireScripts

    <script>
        // Test vanilla drag
        setTimeout(() => {
            const testList = document.getElementById('test-list');
            if (testList) {
                let draggedElement = null;
                let placeholder = null;

                testList.addEventListener('mousedown', (e) => {
                    const handle = e.target.closest('.drag-handle');
                    if (handle) {
                        draggedElement = handle.closest('.slide-item');

                    }
                });

                testList.addEventListener('mouseup', () => {
                    if (draggedElement) {

                        draggedElement = null;
                    }
                });
            }
        }, 500);
    </script>
</body>
</html>