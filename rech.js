function getXMLHttpRequest() {
	var connectU = null;
	
	if (window.XMLHttpRequest || window.ActiveXObject) {
		if (window.ActiveXObject) {
			try {
				connectU = new ActiveXObject("Msxml2.XMLHTTP");
			} catch(e) {
				connectU = new ActiveXObject("Microsoft.XMLHTTP");
			}
		} else {
			connectU = new XMLHttpRequest(); 
		}
	} else {
		alert("Votre navigateur ne supporte pas l'objet XMLHTTPRequest...");
		return null;
	}
	
	return connectU;
}
function request(callback) {
	
	var connectU = getXMLHttpRequest();
	
	connectU.onreadystatechange = function() {
		if (connectU.readyState == 4 && (connectU.status == 200 || connectU.status == 0)) {
			callback(connectU.responseXML);
		}
	};
	
	var elt = encodeURIComponent(document.getElementById("search").value);
	
		
		connectU.open("GET", "rech.php?element=" + elt, true);
		connectU.send(null);
	
	
	
}

function reponse(oData) {
	
	 var nodes = oData.getElementsByTagName("item");
		
	document.getElementById("moteur").style.display="block";
	
	document.getElementById("moteur").innerHTML="";
	
	var moteur_item = document.createElement("div");

	var item = "";
	for (var i=0, c=nodes.length; i<c; i++) {
		
		
		item = "<a href=\"user.php?id=" + nodes[i].getAttribute("id") + "\"><div class=\"col-lg-12\">";
		item +="<img src=\""+ nodes[i].getAttribute("urlimg") +"\" style=\"width:50px;height:50px;float:left;margin:2px;\">"+ nodes[i].getAttribute("name") +"<br>";
		item +="<span style=\"font-size:12px;color:black;\">" + nodes[i].getAttribute("sexe") + "<br> " + nodes[i].getAttribute("adresse") + " </span></div></a>";
		
		moteur_item.innerHTML += item;

		// avat=document.createElement("img");
			// avat.id="imgch";
			
			// nomImag=nodes[i].getAttribute("name");
			
	    // if(nomImag!="")
		// {
			
			// avat.src="avatar/"+ nomImag ;
			
		// }
	     // else
		// {
			// nomImag="membre.jpg";
			
			// avat.src= nomImag;
			
		}
	document.getElementById("moteur").appendChild(moteur_item);	
		
		
	}

function cache(ceci){
	if(ceci.value.length<1){
		document.getElementById("moteur").style.display='none';
	}
}
	


