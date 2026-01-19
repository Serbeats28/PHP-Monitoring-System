<template>
  <div>
    <div class="container d-flex align-items-center mt-3 mb-2" style="gap: 8px;">
      <button class="btn btn-primary" @click="btnRefresh">Refresh</button>
      <button v-for="item in userAccess" :key="item.Id"
      class="btn btn-primary" @click="GridAction(item.Code.toLowerCase())">{{ item.Description }}</button>
    </div>
    <div class="ag-theme-material">
      <AgGridVue
          ref="agGridRef"
          v-bind="gridOptions"
          :columnDefs="columnDefs"
          :rowData="rowData"
          :suppressPaginationPanel="true"
          :domLayout="'autoHeight'"
          :overlayNoRowsTemplate="overlayNoRowsTemplate"
          @grid-ready="onGridReady"
      />
      <div v-if="isVisible" class="d-flex justify-content-between align-items-center mt-3">
        <div>
          <span>Total Records: {{ totalRecords }}</span>
        </div>

        <div class="d-flex align-items-center gap-2" v-if="!isLoadAll">
          <button class="btn btn-light btn-sm" @click="goToFirstPage" :disabled="currentPage == 1">«</button>
          <button class="btn btn-light btn-sm" @click="goToPrevPage" :disabled="currentPage == 1">‹</button>

          <span class="mx-2">{{ currentPage }} of {{ totalPages }}</span>

          <button class="btn btn-light btn-sm" @click="goToNextPage" :disabled="currentPage == totalPages">›</button>
          <button class="btn btn-light btn-sm" @click="goToLastPage" :disabled="currentPage == totalPages">»</button>

          <button class="btn btn-outline-secondary btn-sm ms-3" @click="loadAll">
            Load All
          </button>
        </div>
      </div>
    </div>
    <ModalComponent 
      v-if="!isModalHiding"
      ref="universalModal"
      :modal-title="modalTitle" 
      :form="props.form" 
      :isModalHiding="isModalHiding"
      :isEdit="isEdit" 
      :isView="isView"
      :isNew="isNew"
      :saving-url="props.savingUrl"
      :data-by-id="props.dataById"
      :delete-by-id="props.deleteById"
      @close="handleCloseModal"
    />
  </div>
</template>

<script setup>
// import { Modal } from 'bootstrap/dist/js/bootstrap.bundle.min'
import { ref, watch, onMounted, nextTick , watchEffect} from 'vue'
import { AgGridVue } from 'ag-grid-vue3'
import ApiRequest from '../common/ApiConfig'
import { getUserAccess, GridTableHelper, showWaitBox, closeWaitBox, errorMessageBox, confirmationBox} from '../common/common'
import ModalComponent from './ModalView.vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const userAccess = ref([])

watchEffect(async () =>{
  try {
    const response = await getUserAccess(route.query.code)

    if(response['error_message'].length > 0){
      router.push('/home')
      errorMessageBox(response['error_message'])
      closeWaitBox()
      return
    }

    userAccess.value = response['Access']
  } 
  catch (err) {}
})

const GridAction = async (code) =>{
    if(code == 'new')await btnNew()
    else if(code == 'open') await btnOpen()
    else if(code == 'edit') await btnEdit()
    else if(code == 'delete') await btnDelete()
}


const gridApi = ref([]) // store first load data
const gridColumnApi = ref([]) // store column
const gridOptions = ref({})
const agGridRef = ref(null)

const columnDefs = ref([])
const rowData = ref([])

//variable for grid view table
const overlayNoRowsTemplate = '<span class="ag-overlay-loading-center">No data to show</span>' 
const isVisible = ref(false)
const totalRecords = ref(0)
const currentPage = ref(1)
const totalPages = ref(1)
const isLoadAll = ref(false)

const props = defineProps({
  apiURL: {type: String, require: true},
  method: {type: String, require: true},
  form: {type: Object},
  modalTitle: {type: String},
  savingUrl: {type: String},
  dataById: {type: String},
  deleteById: {type: String},
  // otherParameter: {type: Object}
})

// function for grid view
const onGridReady = (params) =>{
  gridApi.value = params.api
  gridColumnApi.value = params.columnApi
  loadData(isLoadAll.value, currentPage.value)

}

const goToFirstPage = () =>{
  currentPage.value = 1
  loadData(isLoadAll.value, currentPage.value)
}

const goToPrevPage = () =>{
  if(currentPage.value > 1){
    currentPage.value -= 1
    loadData(isLoadAll.value, currentPage.value)
  }
}

const goToNextPage = () =>{
  if(currentPage.value < totalPages.value){
    currentPage.value += 1
    loadData(isLoadAll.value, currentPage.value)
  }
}

const goToLastPage = () =>{
  currentPage.value = totalPages.value
  loadData(isLoadAll.value, currentPage.value)
}

const loadAll = () =>{
  isLoadAll.value = true 
  loadData(isLoadAll.value)
}

const loadData = async (isLoadAll, page = 0) =>{
  try {
    if(props.apiURL){
      showWaitBox('Loading data....')
      const res = await ApiRequest[props.method.toLowerCase()](`${props.apiURL}?is_load_all=${isLoadAll}&page=${page}`)
      const result = res['data']

      if(result['error_message'].length > 0){
        errorMessageBox(result['error_message'])
        closeWaitBox()
        return
      }

      const record = GridTableHelper(result['record'])

      columnDefs.value = record['columnDefs']
      rowData.value = record['rowData']
      isVisible.value = record['rowData'].length > 0
      

      gridOptions.value = record['gridOptions']
      totalRecords.value = record['totalCount']
      currentPage.value = result['page']
      totalPages.value = result['total_pages']
      closeWaitBox()
    }
  } 
  catch (err) {
    console.log(err)
    closeWaitBox()
  }
}

//vairable for modal form
const isEdit = ref(false)
const isView = ref(false)
const isNew = ref(false)
const isModalHiding = ref(true)


const btnNew = async () =>{
    isNew.value = false
    isModalHiding.value = true
    await nextTick()
    
    isNew.value = true
    isModalHiding.value = false
}

const btnOpen = async () =>{
  const selectedRows = agGridRef.value.api.getSelectedRows()
  if(selectedRows.length == 0) return
  props.form.Id.value = selectedRows.map(row => row.Id)[0]
  await nextTick()
  isView.value = true
  isModalHiding.value = false
}

const btnEdit = async () =>{
  const selectedRows = agGridRef.value.api.getSelectedRows()
  if(selectedRows.length == 0) return
  props.form.Id.value = selectedRows.map(row => row.Id)[0]
  await nextTick()
  isEdit.value = true
  isModalHiding.value = false
}

const btnDelete = async () =>{
  const selectedRows = agGridRef.value.api.getSelectedRows()
  if(selectedRows.length == 0) return
  const Ids = selectedRows.map(row => row.Id)
  await nextTick()

  confirmationBox('Are you sure you want to delete this record?', async() =>{
    const res = await ApiRequest.post(`${props.deleteById}`,{Ids: JSON.stringify(Ids)})
    const response = res['data']

    if(response['error_message'].length > 0){
      errorMessageBox(response['error_message'])
      closeWaitBox()
      return
    }

    if(response['isDeleted']) loadData(false)
  })
}

const btnRefresh = () =>{
  showWaitBox('loading grid data....')
  isLoadAll.value = false
  loadData(false)
}

const handleCloseModal = () =>{
  isModalHiding.value = true
  isNew.value = false
  isEdit.value = false
  isView.value = false
  loadData(false)
}

</script>
<style scoped>
  .ag-theme-material{
    overflow-y: auto;
    
  }
  ::v-deep(.ag-body-horizontal-scroll-viewport){
    display: none !important;
  }
</style>