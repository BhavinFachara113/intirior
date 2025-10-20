<?php
include_once("header.php");
?>
<!-- <!DOCTYPE html>
<html lang="en">

<head>
	<title>Klift - Free Bootstrap 4 Template by Colorlib</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Abril+Fatface" rel="stylesheet">

	<link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
	<link rel="stylesheet" href="css/animate.css">

	<link rel="stylesheet" href="css/owl.carousel.min.css">
	<link rel="stylesheet" href="css/owl.theme.default.min.css">
	<link rel="stylesheet" href="css/magnific-popup.css">

	<link rel="stylesheet" href="css/aos.css">

	<link rel="stylesheet" href="css/ionicons.min.css">

	<link rel="stylesheet" href="css/bootstrap-datepicker.css">
	<link rel="stylesheet" href="css/jquery.timepicker.css">


	<link rel="stylesheet" href="css/flaticon.css">
	<link rel="stylesheet" href="css/icomoon.css">
	<link rel="stylesheet" href="css/style.css">
	<style>
		.image-container {
			width: 100%;
			height: 150px;
			/* Adjust this to your desired uniform height */
			overflow: hidden;
			display: flex;
			justify-content: center;
			align-items: center;
			background-color: #f8f9fa;
			/* Optional background color for consistency */
		}

		.image-container img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			/* Ensures images fill the container without distortion */
		}

		.custom-container {
			padding-left: 20px;
			padding-right: 20px;
		}
	</style>
</head>

<body>

	<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
		<div class="container">
			<a class="navbar-brand" href="index.html">Klift</a>
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
				aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="oi oi-menu"></span> Menu
			</button>

			<div class="collapse navbar-collapse" id="ftco-nav">
				<ul class="navbar-nav ml-auto">
					<li class="nav-item"><a href="index.html" class="nav-link">Home</a></li>
					<li class="nav-item"><a href="about.html" class="nav-link">About</a></li>
					<li class="nav-item active"><a href="project.html" class="nav-link">Project</a></li>
					<li class="nav-item"><a href="services.html" class="nav-link">Services</a></li>
					<li class="nav-item"><a href="blog.html" class="nav-link">Blog</a></li>
					<li class="nav-item"><a href="contact.html" class="nav-link">Contact</a></li>
				</ul>
			</div>
		</div>
	</nav>
	END nav -->

	<section class="home-slider js-fullheight owl-carousel">
		<div class="slider-item js-fullheight" style="background-image:url(images/badroom/img11.jpg);">
			<div class="overlay"></div> 
			<div class="container">
				<div class="row slider-text justify-content-center align-items-center">

					<div class="col-md-7 col-sm-12 text-center ftco-animate">
						<h1 class="mb-3 mt-5 bread">Project</h1>
						<p class="breadcrumbs"><span class="mr-2"><a href="index.php">Home</a></span>
							<span>Project</span></p>
					</div>

				</div>
			</div>
		</div>
	</section>

	<div class="text-center" style="margin-top: 50px;">
		<h2 class="fw-bold mb-3">Living Room Inspiration</h2>
		<p class="lead text-muted">Explore elegant designs to make your living room the heart of your home.</p>
	</div>

	<div class="container px-4 my-4">
		<div class="row g-4">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img1.jpg" alt="Image 1" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img2.jpg" alt="Image 2" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img3.jpg" alt="Image 3" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img4.jpg" alt="Image 4" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img5.jpg" alt="Image 1" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img6.jpg" alt="Image 2" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img7.jpg" alt="Image 3" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img8.jpg" alt="Image 4" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img9.jpg" alt="Image 1" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img10.jpg" alt="Image 2" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img11.jpg" alt="Image 3" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img12.jpg" alt="Image 4" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img13.jpg" alt="Image 1" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img14.jpg" alt="Image 2" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img15.jpg" alt="Image 3" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img16.jpg" alt="Image 4" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img17.jpg" alt="Image 1" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img18.jpg" alt="Image 2" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img19.jpg" alt="Image 3" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/living_room/img20.jpg" alt="Image 4" class="img-fluid rounded"
						data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<!-- Modal for Full-Screen Image -->
		<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<img id="modalImage" src="" class="img-fluid" alt="Full-Screen View">
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Include Bootstrap JS Bundle -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		// Function to update the modal with the clicked image
		function showImage(imageElement) {
			const modalImage = document.getElementById('modalImage');
			modalImage.src = imageElement.src; // Set the modal image source to the clicked image's source
			modalImage.alt = imageElement.alt; // Update the alt text for accessibility
		}
	</script>




	<div class="text-center" style="margin-top: 50px;">
		<h2 class="fw-bold mb-3">Dreamy Bedroom Designs</h2>
		<p class="lead text-muted">Transform your bedroom into a sanctuary of comfort and style.</p>
	</div>
	<div class="container px-4 my-4">
		<div class="row g-4">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img1.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img2.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img3.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img4.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img5.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img6.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img7.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img8.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img9.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img10.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img11.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img12.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img13.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img14.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img15.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img16.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img17.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img18.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img19.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/badroom/img20.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<!-- Modal for Full-Screen Image -->
		<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<img id="modalImage" src="" class="img-fluid" alt="Full-Screen View">
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Include Bootstrap JS Bundle -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		// Function to update the modal with the clicked image
		function showImage(imageElement) {
			const modalImage = document.getElementById('modalImage');
			modalImage.src = imageElement.src; // Set the modal image source to the clicked image's source
			modalImage.alt = imageElement.alt; // Update the alt text for accessibility
		}
	</script>




	<div class="text-center" style="margin-top: 50px;">
		<h2 class="fw-bold mb-3">Luxurious Bathroom Transformations</h2>
		<p class="lead text-muted">Turn your bathroom into a peaceful oasis with elegant and functional designs.</p>
	</div>

	<div class="container px-4 my-4">
		<div class="row g-4">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img1.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img2.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img3.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img4.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img5.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img6.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img7.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img8.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img9.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img10.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img11.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img12.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img13.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img14.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img15.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img16.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<div class="row g-4" style="margin-top: 30px;">
			<!-- Repeat this block for each image -->
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img17.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img18.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img19.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<div class="col-6 col-md-3">
				<div class="image-container">
					<img src="images/bathroom/img20.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
						data-bs-target="#imageModal" onclick="showImage(this)">
				</div>
			</div>
			<!-- Continue adding images -->
		</div>

		<!-- Modal for Full-Screen Image -->
		<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<img id="modalImage" src="" class="img-fluid" alt="Full-Screen View">
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Include Bootstrap JS Bundle -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		// Function to update the modal with the clicked image
		function showImage(imageElement) {
			const modalImage = document.getElementById('modalImage');
			modalImage.src = imageElement.src; // Set the modal image source to the clicked image's source
			modalImage.alt = imageElement.alt; // Update the alt text for accessibility
		}
	</script>





<div class="text-center" style="margin-top: 50px;">
	<h2 class="fw-bold mb-3">Sleek and Stylish Kitchen Designs</h2>
	<p class="lead text-muted">Elevate your cooking space with modern designs that combine style and functionality.</p>
  </div>
  
<div class="container px-4 my-4">
	<div class="row g-4">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img1.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img2.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img3.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img4.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img5.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img6.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img7.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img8.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img9.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img10.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img11.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img12.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img13.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img14.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img15.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img16.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img17.jpg" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img18.jpg" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img19.jpg" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/kitchen/img20.jpg" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<!-- Modal for Full-Screen Image -->
	<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<img id="modalImage" src="" class="img-fluid" alt="Full-Screen View">
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Include Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
	// Function to update the modal with the clicked image
	function showImage(imageElement) {
		const modalImage = document.getElementById('modalImage');
		modalImage.src = imageElement.src; // Set the modal image source to the clicked image's source
		modalImage.alt = imageElement.alt; // Update the alt text for accessibility
	}
</script>



<div class="text-center" style="margin-top: 50px;">
	<h2 class="fw-bold mb-3">Elegant Wardrobes for Every Space</h2>
	<p class="lead text-muted">Maximize your space with stylish and functional wardrobe designs.</p>
  </div>
  
  
<div class="container px-4 my-4">
	<div class="row g-4">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img1.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img2.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img3.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img4.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img5.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img6.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img7.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img8.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img9.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img10.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img11.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img12.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img13.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img14.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img15.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img16.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<div class="row g-4" style="margin-top: 30px;">
		<!-- Repeat this block for each image -->
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img17.png" alt="Image 1" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img18.png" alt="Image 2" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img19.png" alt="Image 3" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<div class="col-6 col-md-3">
			<div class="image-container">
				<img src="images/wardrob/img20.png" alt="Image 4" class="img-fluid rounded" data-bs-toggle="modal"
					data-bs-target="#imageModal" onclick="showImage(this)">
			</div>
		</div>
		<!-- Continue adding images -->
	</div>

	<!-- Modal for Full-Screen Image -->
	<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<img id="modalImage" src="" class="img-fluid" alt="Full-Screen View">
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Include Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
	// Function to update the modal with the clicked image
	function showImage(imageElement) {
		const modalImage = document.getElementById('modalImage');
		modalImage.src = imageElement.src; // Set the modal image source to the clicked image's source
		modalImage.alt = imageElement.alt; // Update the alt text for accessibility
	}
</script>

<?php
include_once("footer.php");
?>