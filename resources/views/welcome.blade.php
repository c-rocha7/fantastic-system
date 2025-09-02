<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apryse</title>
</head>
<script src='WebViewer/lib/webviewer.min.js'></script>

<body class="antialiased">
    <div id='viewer' style='width: 1024px; height: 600px; margin: 0 auto;'></div>
    <script>
        WebViewer({
                path: 'WebViewer/lib', // path to the Apryse 'lib' folder on your server
                licenseKey: '{{ config("app.pdftron.key") }}', // sign up to get a key at https://dev.apryse.com
                initialDoc: 'https://pdftron.s3.amazonaws.com/downloads/pl/webviewer-demo.pdf',
                // initialDoc: '/path/to/my/file.pdf', // You can also use documents on your server
            }, document.getElementById('viewer'))
            .then(instance => {
                const {
                    documentViewer,
                    annotationManager
                } = instance.Core;
                // call methods from instance, documentViewer and annotationManager as needed
                // you can also access major namespaces from the instance as follows:
                // const Tools = instance.Core.Tools;
                // const Annotations = instance.Core.Annotations;

                documentViewer.addEventListener('documentLoaded', () => {
                    // call methods relating to the loaded document
                });
            });
    </script>
</body>

</html>
