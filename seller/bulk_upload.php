<?php include 'check.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Muskan Seller | Bulk Artifact Import</title>
    <?php include 'includes/css.php'; ?>
</head>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/aside.php'; active('product', 'bulk'); ?>

        <div class="content-wrapper">
            <?php pagePath('Bulk Artifact Import', [["title" => "Home", "url" => "./"], ["title" => "Bulk Add", "url" => "#"]]); ?>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-success card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">CSV Upload</h3>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Upload a .csv file containing multiple artifacts to add them to your inventory instantly.</p>
                                    
                                    <form action="process_bulk.php" method="POST" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="csvFile">Choose CSV File</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="csvFile" name="csvFile" accept=".csv" required>
                                                    <label class="custom-file-label" for="csvFile">Select artifact.csv</label>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-block mt-4">
                                            <i class="fas fa-upload mr-2"></i> Ignite Bulk Import
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">CSV Template Guide</h3>
                                </div>
                                <div class="card-body">
                                    <p>Your CSV should have the following headers (no spaces):</p>
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-light">
                                                <th>Column</th>
                                                <th>Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr><td>name</td><td>Title of the artifact</td></tr>
                                            <tr><td>category_id</td><td>ID (1:Phone, 2:Tablet, etc)</td></tr>
                                            <tr><td>price_old</td><td>Previous MSRP</td></tr>
                                            <tr><td>price_current</td><td>Sale Price</td></tr>
                                            <tr><td>quantity</td><td>Stock count</td></tr>
                                            <tr><td>description</td><td>Detailed text</td></tr>
                                        </tbody>
                                    </table>
                                    <a href="sample_artifacts.csv" class="btn btn-outline-info btn-sm mt-3" download>
                                        <i class="fas fa-download mr-1"></i> Download Sample CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <?php include 'includes/footer.php'; ?>
    </div>
    <?php include 'includes/js.php'; ?>
    <script>
        // Update filename on label
        document.querySelector('.custom-file-input').addEventListener('change',function(e){
            var fileName = document.getElementById("csvFile").files[0].name;
            var nextSibling = e.target.nextElementSibling
            nextSibling.innerText = fileName
        })
    </script>
</body>
</html>
