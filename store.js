const person = document.getElementById('person')
const backnav = document.querySelector('.back-nav')
const slidernav = document.querySelector('.slider-nav')


person.onclick=()=>
{
slidernav.classList.add('navnav')
}
backnav.onclick=()=>
{
slidernav.classList.remove('navnav')

}


