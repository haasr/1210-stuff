<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>PHP Includes</title>
	<link rel="icon" href="images/php.png">
	<link rel='stylesheet' href='css/style.css'>

	<!-- Redesigned form styles in forms.css: -->
	<link rel='stylesheet' href='css/forms.css'>
</head>
<body class="bg-geometric-1">
	<?php include 'lib/banner.php';?>
	<?php include 'lib/nav.php';?>
	<!-- Modal: use tabindex -1 
	
	 It allows you to programmatically move the keyboard focus to the dialog itself using .focus()
	 when it opens, which ensures screen readers immediately announce the modal's title and role.
	 Because it is negative, the dialog container itself will not be reachable via the Tab key
	 during normal navigation.
	-->
	<div class="modal" tabindex="-1">
		<div class="modal-content" style="background-color: #eeeeee;">
			<div style="margin-bottom: 2em;">
				<button class="close-button" id="close-modal">🗙</button>
			</div>
			<div class="modal-textbox-wrapper">
				<div class="modal-textbox" id="modal-tosbox" name="modal-textarea">
				</div>
			</div>
		</div>
	</div>
	<div class="wrapper bg-white-translucent border-teal-solid light-shadow br-8">
		<section class="form-container">
			<h1 class="text-primary">Contact</h1>

			<form id="contactForm" action="lib/processForm.php" method="get">
				<div class="form-group-flex">
					<label class="col-25" for="first">First name: </label>
					<input class="col-75" id="first" type="text" name="lastname" placeholder="First Name">
				</div>

				<div class="form-group-flex">
					<label class="col-25" for="last">Last name: </label>
					<input class="col-75" id="last" type="text" name="lastname" placeholder="Last Name">
				</div>
				
				<div class="form-group-flex">
					<label class="col-25" for="email">Email: </label>
					<input class="col-75" id="email" type="email" name="email" placeholder="Email Address">
				</div>
				
				<div class="form-group-flex">
					<label class="col-25" for="phone">Phone: </label>
					<input class="col-75" id="phone" type="text" name="phone" placeholder="Telephone">
				</div>
			
				<div class="form-group-flex">
					<label class="col-25" for="comments">Comments: </label>
					<textarea class="col-75" id="comments" name="comments" rows="5" placeholder="Please add your comments"></textarea>
				</div>

				<div class="form-group-flex">
					<label class="col-25" for="tos">Terms of Service:</label>
					<div class="col-75 tos-box">
						<input id="tos" type="checkbox" name="Terms of Service" required="" aria-labelledby="tos-description">
						<span id="tos-description">
							I agree to the <button type="button" onclick="openModal();" class="tos-hyperlink">Terms of Service</button>.
						</span>
					</div>
				</div>
				
				<div class="button-group-grid">
					<input class="text-light" id="submitBtn" type="submit" value="Submit">
					<input class="text-light" id="resetBtn" type="reset" value="Reset">
				</div>
			</form>
		</section>
	</div>
	<?php include 'lib/footer.php';?>
	<script>
		window.addEventListener("beforeunload", () => {
			document.getElementById("contactForm").reset();
		});

		const modal = document.getElementsByClassName("modal")[0];
		const closeModal = document.getElementById('close-modal');
		const tosbox = document.getElementById("modal-tosbox");

		const tos = `
		<h2 class="text-secondary">Terms of Service ("Terms")</h2>
		<h3>Last updated on 18 January, 2023.</h3>           
		These Terms govern your access to and use of ClassManager (the "Service") operated by Ryan Haas ("Ryan").
		Note that ClassManager is not a business or a trademarked name, therefore, these Terms are not legally
		binding. Rather, they explicate what I, Ryan, consider acceptable use of the Service and how I will use
		data and files stored on the Service.
		<h3>Acceptable Use Policy (AUP)</h3>
		By registering an account as part of the Service, you agree to the following conditions.
		<br>
		<p style="margin-left: 12px;">1. You may not use the Service to violate the security or integrity of any network, computer or communications
		system, software application, or network or computing device.</p>
		<p style="margin-left: 12px;">2. You may not use the Service for storing personal files or materials. You may only
		use the Service for storing educational files or materials and for facilitating education.</p>
		<p style="margin-left: 12px;">3. You may export and download documents that you have created or uploaded
		from your own user profile, however, you are strictly forbidden from attempting to export or download
		internal system information, assets, or materials without my explicit permission.</p>
		<h3>Privacy Policy</h3>
		I (Ryan) will not share any user information whatsoever with any third parties. 
		<br>
		<h4 style="font-style: italic;">Cookies</h4>
		I currently do not use cookies but I reserve the right to implement cookies in the future for improving the
		end-user's experience and for internal analytics (analytics that I would use to understand the general regions
		from which I receive web traffic, the amount of unique website visits, the amount of traffic on particular
		pages, average time spent on particular pages, average number of requests by time of day, etc.). In no case
		would analytics cookies be used to store any personally identifiable information (PII), rather, I would be
		using them to discover aggregate trends.
		<br>
		<h4 style="font-style: italic;">Personally Identifiable Information (PII)</h4>
		Names and email addresses are the only explicit PII that is stored in this Service's internal database.
		All internal data is secured and I will not share any PII stored in the database associated with any user's
		account or any institution with any third parties.
		<h3>Termination</h3>
		I reserve the right to terminate a user's account access for any reason (of course I
		do, this isn't a legal agreement), however, assuming you use the Service in accordance to my AUP (above),
		I should not have any reason to do that.
		<br>
		<p style="margin-left: 12px;">In the event that I decide to end the Service, I will give advance notice to all users
		and I will prompt users to export files or materials uploaded to or created within the Service. I intend to keep
		this Service runnning as long as I receive donations that offset at least the majority of my server and domain
		expenses.</p>
		`;

		tosbox.innerHTML = tos;

		function openModal() {
			modal.style.display = "block";
			
			/**
			 * Important keyboard accessibility note!
			 * 
			 * Modal must be focused when it opens (make sure that modal has been set with tabindex="-1" in HTML)
			 */
			modal.focus();
		}

		// Close on Escape key
		modal.addEventListener("keydown", function(e) {
			if (e.key === "Escape") {
				modal.style.display = "none";
				document.getElementById("tos").focus(); // Important: return focus to the checkbox
			}
		})

		// When the user clicks on <span> (x), close the modal
		closeModal.onclick = function() {
			modal.style.display = "none";
			document.getElementById("tos").focus(); // Important: return focus on click too
		}
	</script>
	<?php include 'lib/w3c.php';?>
</body>
</html>