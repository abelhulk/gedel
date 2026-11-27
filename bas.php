	<script src="bootstrap/js/jquery.js"></script>
	<script src="bootstrap/js/popover.js"></script>
	<script src="bootstrap/js/carousel.js"></script>
	<script src="bootstrap/js/tooltip.js"></script>
	<script src="bootstrap/js/tab.js"></script>
	<script src="bootstrap/js/modal.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript">

$(function (){
		$('.carousel').carousel({ interval: 3000 });
	});

$(function () {
$('#first').click(function() { $('.carousel').carousel(0); });
$('#prev').click(function() {$('.carousel').carousel('prev'); });
$('#previous').click(function() {$('.carousel').carousel('prev'); });
$('#pause').click(function() { $('.carousel').carousel('pause');});
$('#play').click(function() { $('.carousel').carousel('cycle');});
$('#next').click(function() { $('.carousel').carousel('next');});
$('#last').click(function() { $('.carousel').carousel(2); });});

$('.carousel').on('slid.bs.carousel', function () {
var total = $('.item').length;
var current = $('.item.active').index() + 1;
$('.label').text(current + ' / '+ total);
});

$(function (){
$('a').tooltip({ placement:'bottom' });
$('input').tooltip({ placement:'top' });
});

$(function (){
$("#afficher").click(function() {
$("#afficher").hide();
$(".alert").show("slow");
});
$(".close").click(function() {
$(".alert").hide("slow");
$("#afficher").show();
});
});
</script>
<script src="bootstrap/js/bootstrap-datepicker.js"></script>
<script>
	$(document).ready(function(){
		$('#dateDebutFonction').datepicker({
			format: "dd/mm/yyyy"
		});
	});
</script>
	</body>
</html>
<?php 
	if(isset($_GET['action']) && $_GET['action']=="off"){
		session_destroy();
		redirection("index.php");
	}
?>