<template>
<div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark collapsed" id="side-bar-menu">
   <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
      <ul class="mt-4 nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start">
         <router-link to="/home" class="nav-link text-white px-3 w-100" href="#">Home</router-link>
         <li class="nav-item w-100" v-for="item in menu" :key="item.id">
            <router-link :to="`/${item.code}?code=${item.code}&title=${item.description}`" class="nav-link text-white px-3 w-100" href="#">{{ item.description }}</router-link>
         </li>
      </ul>
   </div>
</div>
</template>

<script setup>
   import {ref, onMounted} from 'vue'
   import { closeWaitBox, processMenu, showWaitBox } from '.././common/common'

   const menu = ref([])
   onMounted(async () =>{
      try {
         showWaitBox('Loading')
         const menus = await processMenu()
         if (Array.isArray(menus)) menu.value = menus
         closeWaitBox()
      } 
      catch (err) {
         console.log(err)
      }
   })

</script>

<style scoped>
#sidebar {
   transition: all 0.3s ease;
}
#sidebar.collapsed {
   width: 70px !important;
}
#sidebar .nav-link {
   color: rgba(255, 255, 255, 0.8);
}
#sidebar .nav-link.router-link-active {
   background-color: #0d6efd;
   color: #fff !important;
   border-radius: 5px;
}
</style>
