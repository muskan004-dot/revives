<?php include 'check.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Muskan Admin | Communications</title>
    <?php include 'includes/css.php'; ?>
</head>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/aside.php'; active('messages', 'messages'); ?>

        <div class="content-wrapper">
            <?php pagePath('Inbox', [["title" => "Home", "url" => "./"], ["title" => "Messages", "url" => "#"]]); ?>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="#" class="btn btn-primary btn-block mb-3">Compose</a>

                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Folders</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="nav nav-pills flex-column">
                                        <li class="nav-item active">
                                            <a href="#" class="nav-link">
                                                <i class="fas fa-inbox"></i> Inbox
                                                <span class="badge bg-primary float-right">3</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link">
                                                <i class="far fa-envelope"></i> Sent
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link">
                                                <i class="far fa-file-alt"></i> Drafts
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Inbox</h3>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive mailbox-messages">
                                        <table class="table table-hover table-striped">
                                            <tbody>
                                                <?php
                                                $msgs = $query->rawQuery("SELECT m.*, a.name FROM messages m JOIN accounts a ON m.sender_id = a.id WHERE m.receiver_id = 1 ORDER BY m.created_at DESC");
                                                foreach($msgs as $m):
                                                ?>
                                                <tr>
                                                    <td class="mailbox-star"><a href="#"><i class="fas fa-star text-warning"></i></a></td>
                                                    <td class="mailbox-name"><a href="#"><?= htmlspecialchars($m['name']) ?></a></td>
                                                    <td class="mailbox-subject"><b><?= substr(htmlspecialchars($m['message']), 0, 30) ?>...</b></td>
                                                    <td class="mailbox-attachment"></td>
                                                    <td class="mailbox-date"><?= date('H:i', strtotime($m['created_at'])) ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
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
</body>
</html>
