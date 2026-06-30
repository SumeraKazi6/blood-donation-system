<?php
// Include database connection
include 'includes/db_connect.php';
include 'includes/config.php';

// Get blog slug from URL
$slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';

// Fetch blog post from database
$sql = "SELECT * FROM blog_posts WHERE slug = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $post = $result->fetch_assoc();
    
    // Set page title and description
    $page_title = $post['title'];
    $page_description = $post['excerpt'];
} else {
    // Post not found, redirect to home
    header("Location: index.php");
    exit();
}

// Include header
include 'includes/header.php';
?>

<!-- Main Content -->
<main>
    <section class="section">
        <div class="container">
            <div class="mx-auto" style="max-width: 800px;">
                <div class="mb-4">
                    <a href="index.php#educational" class="text-primary d-flex align-items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Educational Resources
                    </a>
                </div>
                
                <div class="card">
                    <img 
                        src="<?php echo $post['image_url']; ?>" 
                        alt="<?php echo $post['title']; ?>" 
                        class="w-100" 
                        style="max-height: 400px; object-fit: cover;"
                    />
                    <div class="card-body p-5">
                        <h1 class="text-2xl font-bold mb-2"><?php echo $post['title']; ?></h1>
                        <p class="text-gray-600 mb-4">Published on <span class="format-date"><?php echo $post['date']; ?></span></p>
                        
                        <div class="blog-content">
                            <?php echo $post['content']; ?>
                        </div>
                        
                        <div class="mt-6 pt-6 border-top">
                            <h3 class="font-bold mb-3">Share this article</h3>
                            <div class="social-links">
                                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Related Posts -->
                <div class="mt-6">
                    <h2 class="text-2xl font-bold mb-4">Related Articles</h2>
                    <div class="row">
                        <?php
                        // Get other blog posts
                        $sql = "SELECT * FROM blog_posts WHERE slug != ? ORDER BY date DESC LIMIT 3";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $slug);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result && $result->num_rows > 0) {
                            while ($related = $result->fetch_assoc()) {
                                ?>
                                <div class="col col-md-4 mb-4">
                                    <div class="blog-card card">
                                        <img 
                                            src="<?php echo $related['image_url']; ?>" 
                                            alt="<?php echo $related['title']; ?>" 
                                            class="blog-img" 
                                        />
                                        <div class="card-body">
                                            <h3 class="card-title"><?php echo $related['title']; ?></h3>
                                            <p class="blog-meta format-date"><?php echo $related['date']; ?></p>
                                            <a href="blog.php?slug=<?php echo $related['slug']; ?>" class="read-more text-primary">
                                                Read More
                                                <i class="fas fa-arrow-right ml-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            ?>
                            <div class="col">
                                <p>No related articles found</p>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
// Close the database connection
$conn->close();

// Include footer
include 'includes/footer.php';
?>