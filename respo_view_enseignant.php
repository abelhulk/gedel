
	<script language="javascript">
            function confirme( identifiant ){
                    var confirmation = confirm( "Voulez vous vraiment supprimer cet élève ?") ;
                    if( confirmation ){
                            document.location.href = "delete_eleve.php?id="+identifiant ;
                    }
            }
    </script>
<!-- Formulaire enseignant -->

<div class="modal fade " id="view_enseignant" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#enseignant" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-green"> 
				<div class="panel-heading">
						<button href="#" class="close" data-dismiss="modal">x</button> 
						<h4 class="modal-title" id="depart">Liste des enseignants
						</h4> 
				</div>
				<div class="modal-body">
						<div class="col-md-6 col-sm-8 col-xs-8">
							<div class="chat-panel panel panel-default chat-boder chat-panel-head" >
								<div class="panel-heading">
									<i class="fa fa-comments fa-fw"></i>Liste des enseignants
								</div>
							</div>

							<div class="panel-body">
								<?php
									for($i=0; $i<200; $i++){
										echo $i."<br>";
									}
								?>	
										
							</div>
						</div>
				</div>
		</div>	
	</div>
</div>