function loadMessages(){

let item=document.getElementById("item").value;

fetch("fetch_messages.php?item="+item)
.then(res=>res.text())
.then(data=>{
document.getElementById("chat-box").innerHTML=data;
});

}

setInterval(loadMessages,2000);

document.getElementById("chat-form").addEventListener("submit",function(e){

e.preventDefault();

let receiver=document.getElementById("receiver").value;
let item=document.getElementById("item").value;
let message=document.getElementById("message").value;

fetch("send_message.php",{
method:"POST",
headers:{'Content-Type':'application/x-www-form-urlencoded'},
body:`receiver=${receiver}&item=${item}&message=${message}`
});

document.getElementById("message").value="";

});