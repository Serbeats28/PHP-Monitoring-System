<template>
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0 text-primary">Users Task</h2>
        </div>
        
        <GridTableView 
            :modalTitle="title" 
            :api-u-r-l="apiURL" 
            :method="method" 
            :form="dataForm" 
            :data-by-id="dataById"
            :saving-url="savingUrl"
        />
    </div>
</template>
<script setup>
import GridTableView from '../../components/GridTableView.vue'
// for gridview data
const apiURL ='/task/getallusertask'
const method = 'GET'

const title = "Users Task"
const dataById = '/task/usertaskbyid'
const savingUrl = '/task/save'
const dataForm = {
    Id: {value: 0, field: 'input', type: 'hidden', name: 'Id'},
    MasterForm:{
        UserName: {field:'input', type: 'text', require: true, name: 'User Name', style: {width: '300px'}, isEditable: false},
        Name: {field:'input', type: 'text', require: true, name: 'Task Name', style: {width: '300px'}},
        Description: {field:'textarea', require: false, name: 'Description',  style: {width: '300px'}},
        StatusTypeId: {
            field:'select', 
            type: 'select', 
            attribute: 'status_type_id', 
            url:'lookup/getlookup', 
            require: true,
            name: 'Status',
            style: {width: '300px'}
        },
        DateStart: {field:'input', type: 'date', require: true, name: 'Date Start', style: {width: '300px'}},
        DateEnd:  {field:'input',type: 'date', require: true, name: 'Date End', style: {width: '300px'}},
    }
}
</script>