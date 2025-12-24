const wrapper = document.querySelector('.wrapper')
const SignUpLink = document.querySelector('.signup-link')
const SignInLink = document.querySelector('.signin-link')


SignUpLink.onclick=()=>{
    wrapper.classList.add('animate-sign-in')
    wrapper.classList.remove('animate-sign-up')
}
SignInLink.onclick=()=>{
    wrapper.classList.add('animate-sign-up')
    wrapper.classList.remove('animate-sign-in')
}




