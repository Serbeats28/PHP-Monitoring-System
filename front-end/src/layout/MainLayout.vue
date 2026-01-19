<template>
 <div>
   <Navbar />
   <div class="container-fluid" id="parent">
     <div class="row flex-nowrap">
       <Sidebar />
       <main class="col p-3">
         <router-view />
       </main>
     </div>
   </div>
 </div>
</template>

<script setup>
 import Sidebar from '../components/Sidebar.vue'
 import Navbar from '../components/Navbar.vue'
</script>