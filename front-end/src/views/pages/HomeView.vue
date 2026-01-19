<!-- src/views/pages/HomeView.vue -->
<template>
  <div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0 text-primary">Your, Recent Task</h2>
    </div>
    <div class="dashboard-card shadow-sm p-4">
      <h4 class="mb-4">Welcome, {{ user }} 👋</h4>
      <div class="row g-4">
          <div class="col-12 col-sm-6 col-md-4" v-for="item in recentTask">
            <div class="todo-card card h-100 shadow-sm" style="margin-right: 10px;">
              <div class="card-body">
                  <h5>{{ item.Name }}</h5>
                  <p class="card-text text-muted small">{{ item.Description }}</p>
              </div>
              <hr />
              <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                  Task Status: <span class="badge m-2" :class="getBadgeClass(item.Code)" style="font-size: 13px;">
                  {{ item.Status }}</span>
                  <div class="text-end ms-auto">
                    <p class="mb-0 small"><strong>Start:</strong> {{ item.DateStart }}</p>
                    <p class="mb-0 small"><strong>End:</strong> {{ item.DateEnd }}</p>
                </div>
              </div>
            </div>
          </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import {ref, onMounted} from 'vue'
  import { useRouter } from 'vue-router'
  import { showWaitBox, closeWaitBox, errorMessageBox} from '../../common/common'
  import ApiRequest from '../../common/ApiConfig'

  const router = useRouter()
  const user = ref('')
  
  const recentTask = ref([])

  onMounted(async () =>{
    const isLoggedIn = localStorage.getItem('isLoggedIn')
    if(!isLoggedIn || isLoggedIn == false) router.replace({name: 'login'})
    if(localStorage.getItem('Name')) user.value = localStorage.getItem('Name')
    
    await loadRecentTask()
  })
  
  const loadRecentTask = async () =>{
    try {
      showWaitBox('Loading Recent Task...')
      const res = await ApiRequest.get('/task/getrecenttask')
      const response = res['data']

      if(response['error_message'].length > 0) {
        errorMessageBox(response['error_message'])
        closeWaitBox()
        return
      }

      recentTask.value = response['record']
      closeWaitBox()
    } catch (err) {
      console.log(err)
    }
  }


  const getBadgeClass = (status) =>{
    switch (status?.toLowerCase()) {
      case 'pending':
        return 'bg-warning text-dark'
      case 'in progress':
        return 'bg-info text-white'
      case 'completed':
        return 'bg-success text-white'
      case 'cancelled':
        return 'bg-danger text-white'
      default:
        return 'bg-secondary text-white'
    }
  }
</script>

<style scoped>
h2 {
  color: #2c3e50;
}
</style>
