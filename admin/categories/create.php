<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Add Category</h1>
            <p>Create a new product category</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card">

        <form action="store.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Category Name</label>

                <input 
                    type="text" 
                    name="category_name" 
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea 
                    name="description" 
                    class="form-control"
                    rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Category
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>