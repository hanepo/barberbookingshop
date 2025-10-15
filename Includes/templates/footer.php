		
		<footer class="footer_section">
			<div class="container">
				<div class="row">
					<div class="col-md-6 xs-padding">
						<div class="copyright">
							© 
							<script type="text/javascript"> 
								document.write(new Date().getFullYear())
							</script>
							NT BarberShop Powered by Group 23 Sdi
						</div>
					</div>
					<div class="col-md-6 xs-padding">
						<ul class="footer_social">
							<li><a href="my_appointment.php">Orders</a></li>
							<li><a href="#">Terms</a></li>
							<li><a href="./#contact-us">Report Problem</a></li>
						</ul>
					</div>
				</div>
			</div>
		</footer>

	
		<!-- INCLUDE JS SCRIPTS -->

		<script src="Design/js/jquery.min.js"></script>
		<script src="Design/js/bootstrap.min.js"></script>
		<script src="Design/js/bootstrap.bundle.min.js"></script>
		<script src="Design/js/main.js"></script>
		<script>
    window.onload = function () {
        if (window.location.hash === '#contact_status_message') {
            const el = document.getElementById('contact_status_message');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        }
    };
</script>

	</body>

	<!-- END BODY TAG -->

</html>

<!-- END HTML TAG -->