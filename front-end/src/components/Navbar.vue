<template>
 <nav class="sb-topnav navbar navbar-expand navbar-dark bg-primary">
    <div class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
    </div>
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="fw-bold">{{ appName }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
              <li><button class="dropdown-item" @click="logout">Logout</button></li>
            </ul>
        </li>
    </ul>
</nav>
</template>

<script setup>
import { useRouter } from "vue-router";

const router = useRouter();
const appName = "My Todo App";

const logout = () => {
  localStorage.removeItem("isLoggedIn")
  localStorage.removeItem("Token")
  localStorage.removeItem("Role")
  localStorage.removeItem("Name")
  router.push("/")
};
</script>

<style scoped>

</style>
