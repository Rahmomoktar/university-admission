<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>University Admission Portal</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #f8f9fd;
  overflow-x: hidden;
}

/* Header */
header {
  background: linear-gradient(135deg, #3c3384, #e67e22);
  padding: 0 25px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: white;
  position: sticky;
  top: 0;
  z-index: 100;

   
}
header h1 {
  font-size: 1.7rem;
  font-weight: 600;
}
nav a {
  color: white;
  text-decoration: none;
  margin: 0 14px;
  font-weight: 500;
  transition: color 0.3s;


}
nav a:hover {
  color: #ffe7c3;
}

/* Hero */
.hero {
  background: url('https://www.essaywriting.ae/blog/wp-content/uploads/2020/08/PhD-Scholarship-for-Domestic-International-Students-at-University-of-New-England-in-Australia-1024x684.jpg') center/cover no-repeat;
  height: 85vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: white;
  text-align: center;
  position: relative;
}
.hero::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.4);
}
.hero h2 {
  position: relative;
  font-size: 2.8rem;
  max-width: 700px;
  line-height: 1.3;
  animation: fadeUp 1.5s ease-out;
}
.hero p {
  position: relative;
  font-size: 1.1rem;
  margin-top: 10px;
  animation: fadeUp 1.8s ease-out;
}
.hero button {
  position: relative;
  margin-top: 25px;
  background: #e67e22;
  color: white;
  border: none;
  padding: 14px 36px;
  border-radius: 30px;
  font-size: 1.1rem;
  cursor: pointer;
  transition: all 0.3s;
  animation: fadeUp 2s ease-out;
}
.hero button:hover {
  background: #3c3384;
  transform: scale(1.05);
}

/* Universities */
section.universities {
  padding: 70px 40px;
  text-align: center;
}
section.universities h3 {
  font-size: 2rem;
  color: #3c3384;
  margin-bottom: 40px;
}
.swiper {
  width: 90%;
  max-width: 1000px;
  margin: auto;
  padding-bottom: 40px;
}
.swiper-slide {
  background: white;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(60,51,132,0.1);
  overflow: hidden;
  transition: transform 0.3s;
  display: flex;
  flex-direction: column;
  height: 360px; /* fixed height for uniform slides */
}
.swiper-slide:hover {
  transform: translateY(-6px);
}
.swiper-slide img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  flex: 0 0 180px;
}
.slide-body {
  padding: 14px;
  flex: 1 1 auto;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.slide-body h4 {
  margin: 0;
  color: #e67e22;
}
.slide-body .excerpt {
  margin-top: 8px;
  color: #666;
  font-size: 0.95rem;
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
}

/* Why Choose Us */
section.why {
  background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
  color: white;
  padding: 80px 20px;
  text-align: center;
}
section.why h3 {
  font-size: 2rem;
  margin-bottom: 30px;
}
.features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
  max-width: 1000px;
  margin: auto;
}

.feature {
  background: rgba(255,255,255,0.1);
  border-radius: 12px;
  padding: 25px 20px;
  backdrop-filter: blur(8px);
  transition: transform 0.3s;
  text-decoration: none; /* ensures text inside has no underline */
}

.feature:hover {
  transform: translateY(-6px);
}

.feature i {
  font-size: 36px;
  margin-bottom: 12px;
  color: #ffe7c3;
  text-decoration: none; /* removes underline from icon if any */
}

/* Remove underline for all links inside university slides */
.universities .swiper-slide .slide-link {
  text-decoration: none;
  color: inherit; /* keep text color as is */
}

/* Ensure images fit nicely without cropping too much */
.universities .swiper-slide img {
  width: 100%;
  height: 200px; /* adjust height as needed */
  object-fit: cover; /* maintain aspect ratio while filling the box */
  border-radius: 12px;
}


/* Testimonials */
section.testimonials {
  padding: 80px 20px;
  text-align: center;
}
section.testimonials h3 {
  color: #3c3384;
  font-size: 2rem;
  margin-bottom: 40px;
}
.testimonial-container {
  display: flex;
  flex-wrap: wrap;
  gap: 24px;
  justify-content: center;
}
.testimonial {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(60,51,132,0.1);
  padding: 24px;
  max-width: 320px;
  text-align: left;
  transition: transform 0.3s;
}
.testimonial:hover {
  transform: translateY(-5px);
}
.testimonial p {
  font-style: italic;
  color: #555;
}
.testimonial .name {
  font-weight: 600;
  color: #e67e22;
  margin-top: 10px;
}

/* Footer */
footer {
  background: #3c3384;
  color: white;
  text-align: center;
  padding: 25px;
  font-size: 0.95rem;
  margin-top: 60px;
}

/* Animations */
@keyframes fadeUp {
  from {opacity: 0; transform: translateY(40px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>
<?php
require_once 'includes/db.php';
// fetch featured universities (most recent or all) including optional image
// If the `image` column doesn't exist yet in the database, fall back to a query without it
try {
  $uni_res = $conn->query("SELECT id, name, description, location, image FROM universities ORDER BY created_at DESC LIMIT 8");
} catch (mysqli_sql_exception $e) {
  // Likely the `image` column is not present yet. Log and fallback to a safe query.
  error_log('Universities query failed (image column missing?): ' . $e->getMessage());
  $uni_res = $conn->query("SELECT id, name, description, location FROM universities ORDER BY created_at DESC LIMIT 8");
}
?>
</head>
<body>

<header>
  <h1><i class="fa-solid fa-graduation-cap"></i>Admission Uni</h1>
  <nav>
    <a href="#home">Home</a>
    <a href="#universities">Universities</a>
    <a href="#why">Why Us</a>
    <a href="#testimonials">Testimonials</a>
    <a href="contact.php">Contact</a>
  </nav>
</header>

<section class="hero" id="home">
  <h2 data-aos="zoom-in">Find Your Dream University & Begin Your Academic Journey</h2>
  <p data-aos="fade-up">Discover top universities and apply with just a click!</p>
  <button data-aos="fade-up" onclick="window.location.href='landing.php'">Go Here</button>
</section>

<section class="universities" id="universities">
  <h3 data-aos="fade-up">🌍 Featured Universities</h3>
    <div class="swiper" data-aos="fade-up">
      <div class="swiper-wrapper">
        <?php if ($uni_res && $uni_res->num_rows > 0): ?>
          <?php while($u = $uni_res->fetch_assoc()): ?>
            <?php
        // use uploaded image if available, otherwise fallback to unsplash
        $img = 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80';
        if (isset($u['image']) && !empty($u['image']) && file_exists(__DIR__ . '/uploads/universities/' . $u['image'])) {
          $img = 'uploads/universities/' . rawurlencode($u['image']);
        }
              $short = strlen($u['description']) ? htmlspecialchars(substr($u['description'],0,120)) : '';
            ?>
            <div class="swiper-slide">
              <a class="slide-link" href="university_profile.php?id=<?= $u['id'] ?>" aria-label="View profile for <?= htmlspecialchars($u['name'], ENT_QUOTES) ?>">
                <img src="<?= $img ?>" alt="<?= htmlspecialchars($u['name']) ?>" loading="lazy">
                <div class="slide-body">
                  <h4><?= htmlspecialchars($u['name']) ?></h4>
                  <div class="excerpt"><?= $short ?></div>
                </div>
              </a>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="swiper-slide">
            <a class="slide-link" href="#" aria-label="No universities available">
              <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80" alt="" loading="lazy">
              <div class="slide-body">
                <h4>No universities available</h4>
                <div class="excerpt">There are no registered universities yet. Please check back later.</div>
              </div>
            </a>
          </div>
        <?php endif; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>
</section>

<section class="why" id="why" data-aos="fade-up">
  <h3>💡 Why Choose Admission Uni?</h3>
  <div class="features">
    <div class="feature" data-aos="fade-up">
      <i class="fa-solid fa-globe"></i>
      <h4>Global Access</h4>
      <p>Apply to universities anywhere in Somaliland with one platform.</p>
    </div>
    <div class="feature" data-aos="fade-up" data-aos-delay="100">
      <i class="fa-solid fa-user-shield"></i>
      <h4>Secure & Reliable</h4>
      <p>Your data is fully protected with our secure system.</p>
    </div>
    <div class="feature" data-aos="fade-up" data-aos-delay="200">
      <i class="fa-solid fa-bolt"></i>
      <h4>Fast Processing</h4>
      <p>Quick review and response for your university applications.</p>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<?php
require_once 'includes/db.php';

// Pagination setup
$limit = 6; // 2 rows × 3 columns
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// ✅ Total count for pagination
$total_result = $conn->query("SELECT COUNT(*) AS total FROM feedbacks");
$total_row = $total_result->fetch_assoc();
$total_feedbacks = $total_row['total'] ?? 0;
$total_pages = ceil($total_feedbacks / $limit);

// ✅ Fetch feedbacks for current page
$feedbacks = [];
$stmt = $conn->prepare("SELECT * FROM feedbacks ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $feedbacks[] = $row;
}
$stmt->close();
?>

<!-- 🌟 Student Testimonials Section -->
<section class="testimonials" id="testimonials" style="padding:80px 20px; background:#f9fbff;">
    <div class="container" style="max-width:1100px; margin:auto;">
        <h2 style="text-align:center; font-size:2rem; color:#3c3384; margin-bottom:40px;">
            💬 What Students Say
        </h2>

        <?php if (!empty($feedbacks)): ?>
            <div class="testimonial-grid" style="
                display:grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap:25px;
            ">
                <?php foreach($feedbacks as $fb): ?>
                    <div class="testimonial-card" style="
                        background:#f9f9f9;
                        border-radius:14px;
                        padding:25px;
                        box-shadow:0 4px 16px rgba(60,51,132,0.18);
                        transition: all 0.3s ease;
                        cursor:pointer;
                    " 
                    onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 28px rgba(60,51,132,0.25)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px rgba(60,51,132,0.18)';"
                    >
                        <p style="font-style:italic; color:#555; line-height:1.6;">
                            “<?= htmlspecialchars($fb['feedback']) ?>”
                        </p>
                        <h4 style="margin-top:15px; color:#3c3384; font-weight:600;">
                            - <?= htmlspecialchars($fb['student_name']) ?>
                        </h4>
                        <span style="font-size:0.9rem; color:#e67e22;">
                            <?= htmlspecialchars($fb['university_name']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- ✅ Pagination controls with arrows -->
            <div style="text-align:center; margin-top:40px; display:flex; justify-content:center; flex-wrap:wrap; align-items:center; gap:5px;">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>#testimonials" style="
                        padding:8px 14px;
                        border-radius:10px;
                        background:#3c3384;
                        color:#fff;
                        text-decoration:none;
                        font-weight:600;
                        transition: all 0.3s;
                    " onmouseover="this.style.background='#2a2564'" onmouseout="this.style.background='#3c3384'">&#8592;</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?= $i ?>#testimonials" style="
                        padding:8px 14px;
                        border-radius:10px;
                        background:<?= $i == $page ? '#3c3384' : '#f9f9f9' ?>;
                        color:<?= $i == $page ? '#fff' : '#333' ?>;
                        text-decoration:none;
                        font-weight:600;
                        transition: all 0.3s;
                        border:1px solid #3c3384;
                    " onmouseover="this.style.background='#2a2564'; this.style.color='#fff';" onmouseout="this.style.background='<?= $i == $page ? '#3c3384' : '#f9f9f9' ?>'; this.style.color='<?= $i == $page ? '#fff' : '#333' ?>';"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?>#testimonials" style="
                        padding:8px 14px;
                        border-radius:10px;
                        background:#3c3384;
                        color:#fff;
                        text-decoration:none;
                        font-weight:600;
                        transition: all 0.3s;
                    " onmouseover="this.style.background='#2a2564'" onmouseout="this.style.background='#3c3384'">&#8594;</a>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <p style="text-align:center; color:#555;">No student feedbacks yet.</p>
        <?php endif; ?>
    </div>
</section>


<!-- ✅ Styles for pagination -->
<style>
.page-btn {
    display:inline-block;
    padding:10px 16px;
    border-radius:8px;
    text-decoration:none;
    font-weight:500;
    transition: all 0.3s ease;
}
.page-btn:hover {
    transform: translateY(-2px);
}
.arrow-btn {
    background:#007bff;
    color:#fff;
    font-size:1.1rem;
}
.arrow-btn:hover {
    background:#0056b3;
}
</style>

<!-- ✅ Smooth Scroll JS -->
<script>
document.querySelectorAll('.page-btn').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.preventDefault();
        const url = this.getAttribute('href');
        window.location.href = url; // browser jumps to anchor
        // smooth scroll
        const section = document.querySelector('#testimonials');
        if(section){
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>



<footer id="contact">Admission Uni| Designed with ❤️ by Girls
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
AOS.init({ duration: 1000, once: true });
const swiper = new Swiper('.swiper', {
  loop: true,
  slidesPerView: 1,
  spaceBetween: 25,
  pagination: { el: '.swiper-pagination' },
  autoplay: { delay: 2500, disableOnInteraction: false },
  breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
});
</script>

</body>
</html>
