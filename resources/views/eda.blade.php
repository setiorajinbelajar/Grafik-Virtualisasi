<!DOCTYPE html>
<html>

<head>

<title>
EDA Mahasiswa - Scrapbook
</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Poppins:wght@500;700&display=swap" rel="stylesheet">


<style>

*{
box-sizing:border-box;
}


body{

margin:0;

background:#f7e7ce;

font-family:Poppins,sans-serif;

background-image:
radial-gradient(#d8c3a5 1px,transparent 1px);

background-size:25px 25px;

color:#333;

}



.container{

width:90%;
margin:auto;
padding:40px 0;

}



.paper{

background:#fffdf5;

border:3px solid #333;

border-radius:12px;

padding:30px;

box-shadow:8px 8px 0 #333;

position:relative;

}



.paper:before{

content:"";

position:absolute;

top:-15px;

left:40px;

width:80px;

height:25px;

background:#ffda77;

transform:rotate(-5deg);

}



.title{

background:#ffb4a2;

}



h1,h2,h3{

font-family:'Patrick Hand',cursive;

}



h1{

font-size:55px;

}



.grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:25px;

margin-top:35px;

}



.note{

padding:25px;

border:3px solid #333;

box-shadow:5px 5px 0 #333;

}



.yellow{

background:#fff275;

}

.green{

background:#caffbf;

}

.pink{

background:#ffafcc;

}



.number{

font-size:55px;

font-weight:bold;

}



.section{

display:grid;

grid-template-columns:2fr 1fr;

gap:25px;

margin-top:35px;

}



.chart{

background:white;

padding:25px;

border:3px solid #333;

box-shadow:8px 8px 0 #333;

}



.sticker{

background:#a0c4ff;

padding:20px;

border:3px dashed #333;

transform:rotate(2deg);

}




/* KORELASI FIX */

.progress{

height:22px;

width:100%;

background:#ffffff;

border:3px solid #333;

border-radius:20px;

overflow:hidden;

}



.progress-bar{

height:100%;

background:#ff70a6;

border-radius:15px;

}




.correlation-item{

margin-bottom:20px;

}



.correlation-value{

float:right;

font-weight:bold;

}




table{

width:100%;

border-collapse:collapse;

}



th,td{

border:2px solid #333;

padding:10px;

}



th{

background:#ffd166;

}




.alert{

background:#ffd6a5;

border:3px solid #333;

padding:15px;

margin:10px 0;

transform:rotate(-1deg);

}




@media(max-width:800px){

.grid,.section{

grid-template-columns:1fr;

}

}


</style>


</head>



<body>


<div class="container">



<div class="paper title">


<h1>
📒 Dashboard EDA Mahasiswa
</h1>


<p>
Analisis data mahasiswa dalam gaya scrapbook
</p>


</div>





<div class="grid">



<div class="note yellow">

<h2>
👥 Total Data
</h2>


<div class="number">

{{$total}}

</div>


</div>



<div class="note green">


<h2>
🎓 Lulus Tepat Waktu
</h2>


<div class="number">

{{$lulus}}

</div>


</div>




<div class="note pink">


<h2>
⚠ Tidak Tepat Waktu
</h2>


<div class="number">

{{$tidak}}

</div>


</div>


</div>





<div class="section">



<div class="chart">


<h2>
📌 Pola Kelulusan
</h2>


<canvas id="scatter"></canvas>


</div>





<div>



<div class="sticker">


<h2>
📝 Insight
</h2>


<p>

Mahasiswa dengan IPK,
kehadiran, dan SKS tinggi
memiliki kemungkinan lebih besar
lulus tepat waktu.

</p>


</div>




<br>



<div class="paper">


<h2>
📈 Korelasi
</h2>



<div class="correlation-item">

IPK

<span class="correlation-value">
0.3615
</span>


<div class="progress">

<div class="progress-bar"
style="width:72%">
</div>

</div>

</div>





<div class="correlation-item">


Kehadiran

<span class="correlation-value">
0.3034
</span>


<div class="progress">

<div class="progress-bar"
style="width:60%">
</div>

</div>


</div>





<div class="correlation-item">


SKS

<span class="correlation-value">
0.3641
</span>


<div class="progress">

<div class="progress-bar"
style="width:73%">
</div>

</div>


</div>




</div>


</div>


</div>








<div class="paper" style="margin-top:40px">


<h2>
🚨 Anomali Data
</h2>



@foreach($dataset->take(8) as $d)


@if($d->tepat_waktu!="Ya")


<div class="alert">


<b>ID {{$d->id}}</b>

memiliki pola yang tidak sesuai.

</div>


@endif


@endforeach


</div>






<div class="paper" style="margin-top:40px">


<h2>
📚 Data Mahasiswa
</h2>



<table>


<tr>

<th>ID</th>
<th>IPK</th>
<th>Kehadiran</th>
<th>Status</th>

</tr>



@foreach($dataset->take(15) as $d)


<tr>

<td>{{$d->id}}</td>

<td>{{$d->ipk}}</td>

<td>{{$d->kehadiran}}</td>

<td>{{$d->tepat_waktu}}</td>

</tr>


@endforeach


</table>


</div>






</div>








<script>


new Chart(

document.getElementById('scatter'),

{


type:'scatter',


data:{


datasets:[


{

label:'Tepat Waktu',

data:[

@foreach($dataset as $d)

@if($d->tepat_waktu=="Ya")

{

x:{{$d->kehadiran}},
y:{{$d->ipk}}

},

@endif

@endforeach

],

backgroundColor:"#70d6ff"

},



{

label:'Tidak Tepat',

data:[

@foreach($dataset as $d)

@if($d->tepat_waktu!="Ya")

{

x:{{$d->kehadiran}},
y:{{$d->ipk}}

},

@endif

@endforeach

],

backgroundColor:"#ff70a6"

}


]

}

});


</script>



</body>

</html>