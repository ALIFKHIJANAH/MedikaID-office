@extends('layouts.app')

@section('title','AI Health Assistant')

@section('main')

<div class="main-content">
<section class="section">

<div class="section-header">
<h1>AI Health Assistant</h1>
</div>

<div class="card">
<div class="card-body">

<div id="chatbox" style="height:350px;overflow:auto;border:1px solid #ddd;padding:10px"></div>

<input type="text"
id="message"
class="form-control mt-3"
placeholder="Tanya tentang kesehatan...">

<button onclick="sendMessage()" class="btn btn-primary mt-2">
Kirim
</button>

</div>
</div>

</section>
</div>

@endsection



@push('scripts')

<script>

function sendMessage(){

let message = document.getElementById("message").value;

if(message.trim() === ""){
alert("Pesan tidak boleh kosong");
return;
}

let chatbox = document.getElementById("chatbox");

chatbox.innerHTML += "<p><b>Anda:</b> "+message+"</p>";

fetch("{{ route('ai.chat') }}",{

method:"POST",

headers:{
"Content-Type":"application/json",
"X-CSRF-TOKEN":"{{ csrf_token() }}"
},

body:JSON.stringify({
message:message
})

})
.then(response => response.json())
.then(data => {

console.log(data);

let reply = data.response || "AI tidak memberikan jawaban";

chatbox.innerHTML += "<p><b>AI:</b> "+reply+"</p>";

chatbox.scrollTop = chatbox.scrollHeight;

})
.catch(error => {

console.log(error);

chatbox.innerHTML += "<p><b>AI:</b> Terjadi kesalahan</p>";

});

document.getElementById("message").value="";

}



// kirim pesan dengan ENTER
document.getElementById("message").addEventListener("keypress",function(e){

if(e.key === "Enter"){

sendMessage();

}

});

</script>

@endpush