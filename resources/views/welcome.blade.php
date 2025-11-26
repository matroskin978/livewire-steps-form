<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        .update-loading {
            position: absolute;
            width: 100%;
            height: 100%;
            background-color: rgba(255,255,255,.7);
            text-align: center;
            padding-top: 20px;
            z-index: 10;
        }
    </style>
</head>
<body>

<div class="container my-5">

    <div class="row">

        <div class="col-md-4">

            <div class="card" style="min-height: 100px;">
                <livewire:quote-component lazy />
            </div>

        </div>

        <div class="col-md-4">

            <div class="card" style="min-height: 100px;">
                <livewire:weather-component lazy />
            </div>

        </div>

        <div class="col-md-4">

            <livewire:employee-create-component />

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
