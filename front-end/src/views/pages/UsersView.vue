<template>
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0 text-primary">Users</h2>
        </div>

        <GridTableView 
            :modalTitle="title" 
            :api-u-r-l="apiURL" 
            :method="method" 
            :form="dataForm" 
            :saving-url="savingUrl"
            :data-by-id="dataById"
            :delete-by-id="deleteById"
        />
    </div>
</template>

<script setup>
import GridTableView from '../../components/GridTableView.vue'
// for gridview data
const apiURL ='/users/getusers'
const method = 'GET'
// for form
const title = "Users "
const savingUrl = '/users/save'
const dataById = '/users/databyid'
const deleteById = '/users/deletebyid'

const dataForm = {
    Id: {value: 0, field: 'input', type: 'hidden', name: 'Id'},
    MasterForm:{
        FirstName: {field:'input', type: 'text', require: true, name: 'First Name', style: {width: '300px'}},
        LastName: {field:'input',  type: 'text', require: true, name: 'Last Name',  style: {width: '300px'}},
        Email: {field:'input',  type: 'text', require: true, name: 'Email',  style: {width: '300px'}},
        Password: {field:'input',  type: 'password', require: true, name: 'Password',  style: {width: '300px'}},
        UserTypeId: {
            field:'select', 
            type: 'select', 
            attribute: 'user_type_id', 
            url:'lookup/getlookup', 
            require: true,
            name: 'User Role',
            style: {width: '300px'}
        },
        Active: {field: 'input', type: 'checkbox', style: {width: '20px', height: '20px'}, name: 'Active'}
    }
}
</script>