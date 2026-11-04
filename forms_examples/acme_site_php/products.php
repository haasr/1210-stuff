<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>PHP Includes</title>
	<link rel="icon" href="images/php.png">
	<link rel='stylesheet' href='css/style.css'>
</head>
<body class="bg-geometric-2">
	<?php include 'lib/banner.php';?>
	<?php include 'lib/nav.php';?>
	<div class="wrapper bg-white-translucent border-teal-solid light-shadow br-8">
		<section>
			<h1 class="text-primary">Acme Products</h1>
			<article>
				<h2 class="text-secondary">Innovation and Quality You Can Trust</h2>
				<p>
				<img src="images/imgph.jpg" alt="placeholder" class="image-left">
					At Acme, we pride ourselves on delivering a diverse range of products designed to meet the highest standards of quality and innovation. Explore our product categories to find the perfect solutions for your needs.
				</p>
				<h2 class="text-secondary">Technology Solutions</h2>
				<p>
					1. Smart Home Devices: Transform your living space with our state-of-the-art smart home devices. Enjoy convenience, security, and efficiency with our range of products, including:
				</p>
				<p>
					Smart Thermostats: Optimize energy use and maintain the perfect temperature with intelligent climate control.
				<p>
					Smart Lighting: Customize your home lighting with voice commands and automation features.
				</p>
				</p>
				<p>
					Home Security Systems: Ensure your home's safety with our advanced surveillance cameras and alarm systems.
				</p>

				<h2 class="text-secondary">Consumer Electronics</h2>
				<p>
					<img src="images/imgph.jpg" alt="placeholder" class="image-right">
					Stay ahead of the curve with Acme's cutting-edge electronics designed for everyday use:
				</p>
				<ul>
					<li>Smartphones: Experience superior performance and sleek design with our latest models.</li>
					<li>Laptops: Power through your tasks with our high-performance, lightweight laptops.</li>
					<li>Wearable Tech: Stay connected and track your health with our smartwatches and fitness trackers.</li>
				</ul>

				<h2 class="text-secondary">Industrial Solutions</h2>
				<p>
				Automation Systems
				Enhance your industrial operations with Acme's advanced automation solutions:
				</p>
				<ul>
					<li>Robotics</li>
					<li>Sensors and Actuators</li>
					<li>Power Solutions</li>
					<li>Uninterruptible Power Supplies (UPS)</li>
					<li>Generators</li>
					<li>Energy Storage Systems</li>
				</ul>
			</article>
		</section>
	</div>
	<?php include 'lib/footer.php';?>
	<?php include 'lib/w3c.php';?>
</body>
</html>