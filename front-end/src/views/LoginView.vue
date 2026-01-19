<template>
  <div class="d-flex align-items-center justify-content-center vh-100 bg-light">
    <div class="card shadow-sm p-4" style="width: 350px;">
      <h3 class="text-center mb-4">Login</h3>

      <form @submit.prevent="Login">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input
            v-model="email"
            type="text"
            class="form-control"
            placeholder="Enter your email"
            required
          />
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input
            v-model="password"
            type="password"
            class="form-control"
            placeholder="Enter your password"
            required
          />
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>

      <div v-if="errorMessage" class="alert alert-danger mt-3" role="alert">
        {{ errorMessage }}
      </div>
    </div>
  </div>
</template>

<script setup>
  import {ref, onMounted} from 'vue' 
  import {useRouter} from 'vue-router'
  import ApiRequest from '../common/ApiConfig'


  onMounted(() =>{
    const isLoggedIn = localStorage.getItem('isLoggedIn')
    if(isLoggedIn || isLoggedIn == true) router.replace({name: 'home'})
  })


  const email = ref('')
  const password = ref('')
  const errorMessage = ref('')
  const router = useRouter()

  const Login = async () =>{
    try {
      const data = {
        email: email.value,
        password: password.value
      }
      const res = await ApiRequest.post('/login', data)
      const response = res['data']
      if(response['error_message'].length > 0 ){
        errorMessage.value = response['error_message']
        return 
      }

      localStorage.setItem('isLoggedIn', true)
      localStorage.setItem('UserId', response['result']['Id'])
      localStorage.setItem('Role', response['result']['RoleName'])
      localStorage.setItem('Name', response['result']['FormalName'])
      router.push('/home')
    } 
    catch (err) {
      errorMessage.value = err.message
    }
  }

</script>

<style scoped>
.login {
  max-width: 300px;
  margin: 100px auto;
  text-align: center;
}
input, button {
  width: 100%;
  margin: 5px 0;
  padding: 10px;
}
.error {
  color: red;
}
</style>
