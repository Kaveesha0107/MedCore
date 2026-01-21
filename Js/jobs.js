
const dietitianBtn = document.getElementById('dietitian-btn');
const docBtn = document.getElementById('doctor-btn');
const doc=document.getElementById("doctor");
const diet=document.getElementById("dietitian");
const jobss=document.getElementById('jobss');
const lists = document.getElementById('list');
const lists1 = document.getElementById('list1');

function showlist (){
    diet.style.display='none';
    jobss.style.gridTemplateColumns='1fr';
    lists.style.display='block';
    docBtn.style.display='none';
  }


function showlist1 (){
    doc.style.display='none';
    jobss.style.gridTemplateColumns='1fr';
    lists1.style.display='block';
    dietitianBtn.style.display='none';
    // Update dietitian button text and style
}


