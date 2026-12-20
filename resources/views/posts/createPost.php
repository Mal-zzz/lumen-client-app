<html>

<head>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
</head>

<body>
    <div class="container">
        <h1 class="mt-3">Tambah Post</h1>

        <?php if (!empty($alert)) { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($alert) ?></div>
        <?php } ?>

        <?php if (!empty($errors)) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form method="POST" action="/posts/store">
            <div class="form-group">
                <label>User ID</label>
                <input type="number" name="user_id" class="form-control"
                    value="<?php echo htmlspecialchars($old['user_id'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                    value="<?php echo htmlspecialchars($old['title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" rows="4" class="form-control"><?php echo htmlspecialchars($old['content'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <?php foreach (['published', 'draft'] as $s) { ?>
                        <option value="<?php echo $s ?>" <?php echo (($old['status'] ?? '') === $s) ? 'selected' : '' ?>>
                            <?php echo ucfirst($s) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/posts/get-request-json" class="btn btn-secondary">Lihat Daftar Post</a>
        </form>
    </div>
</body>

</html>