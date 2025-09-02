<div>
    <div wire:ignore id="pdf-viewer-{{ md5($pdfUrl) }}" style="width: 100%; height: 600px;"></div>

    <script src="/WebViewer/lib/webviewer.min.js"></script>
    <script>
        document.addEventListener('livewire:load', function() {
            WebViewer({
                    path: '/WebViewer/lib',
                    licenseKey: '{{ config("app.pdftron.key") }}',
                    initialDoc: '{{ $pdfUrl }}',
                }, document.getElementById('pdf-viewer-{{ md5($pdfUrl) }}'))
                .then(instance => {
                    // Configurações adicionais, se necessário
                });
        });
    </script>
</div>
