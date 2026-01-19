<template>
    <div class="custom-modal-container container-fluid" v-if="!isModalHiding">
        <form @submit.prevent="handleSubmit">
            <div class="parent-custom-modal-container">
                <div class="container-fluid modal-tool-bar">
                    
                    <div class="container-tool-bar">
                        <span class="mb-0 fw-bold modal-content-title">{{ modalTitle  }}</span>

                        <div v-if="isNewRef || isEditRef" class="d-flex gap-2">
                            <button type="submit" class="btn btn-sm text-white">
                                <i class="fa-solid fa-save me-1"></i> Save
                            </button>
                            <button type="button" class="btn btn-sm text-white" @click="modalClose()">
                                <i class="fa-solid fa-times me-1"></i> Cancel
                            </button>
                        </div>

                        <div v-if="isViewRef" class="d-flex gap-2">
                            <button
                                type="button"
                                class="btn btn-sm text-white"
                                v-for="item in userAccess"
                                :key="item.Id"
                                @click="ModalAction(item.Code.toLowerCase())"
                            >
                                <i class="fa-solid fa-plus me-1"></i> {{ item.Description }}
                            </button>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm text-white modal-close-button" @click="modalClose()"><i class="fa-solid fa-xmark pt-2 form-icon"></i></button>
                </div>
                <div class="container-fluid">
                    <input v-if="Id.field == 'input'" :type="Id.type" :value="Id.value" v-model="Id.value"/>
                    <div class="row mb-2 mt-2" v-for="(f, k) in holdFormObj" :key="k">
                        <label class="col-sm-2 form-label fw-bold">{{ f.name }}</label>
                        <input 
                            class="form-control col-sm-10" v-if="f.field == 'input' && f.type !== 'checkbox'" 
                            :type="f.type"
                            v-model="formValues[k]"
                            :required="f.require"
                            :style="f.style"
                            :disabled="f._readonly" 
                        />
                        <input 
                            v-if="f.field == 'input' && f.type == 'checkbox'" 
                            :type="f.type"
                            checked
                            :style="f.style"
                            v-model="formValues[k]"
                        />
                        <textarea 
                            class="form-control col-sm-10" v-else-if="f.field == 'textarea'"
                            :required="f.require"
                            v-model="formValues[k]"
                            :style="f.style"
                            :disabled="f._readonly"

                        />
                        <div class="col-sm-10" v-else-if="f.field === 'select'">
                            <div class="input-group" :style="f.style">
                                <input type="hidden" :value="formValues[k]">
                                <input :type="f.type" class="form-control" :value="defaultTextValueForLookup[k]" readonly data-bs-toggle="dropdown" aria-expanded="false"  @click="onChange(f)" :disabled="f._readonly">
                                <button class="btn btn-primary dropdown-toggle text-white" type="button" @click="onChange(f)" data-bs-toggle="dropdown" aria-expanded="false" :disabled="f._readonly"></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li v-if="isLoading" class="dropdown-item text-muted">Loading...</li>
                                    <li class="dropdown-item" v-for="(opt, idx) in lookups[f.attribute]" :key="idx" @click="selectedLookUpOption(k, opt)">{{ opt.Text }}</li>
                                </ul>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </form>
        <div class="container-fluid mt-5">
        </div>
    </div>
</template>

<style scoped>
.custom-modal-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background-color: whitesmoke; /* dim overlay */
    z-index: 1050;
}
.modal-tool-bar{
    background-color: rgb(10, 10, 230);
    display: flex;
    align-items: center;
    padding: 0px 15px;
    justify-content: space-between;
    height: 50px;
    color: #fff;
}
.container-tool-bar{
    display: flex;
    align-items: center;
    gap: 10px;
}
.modal-content-title{
    margin-left: 10px;
    width: 120px;
}
.modal-close-button{
    margin-right: 10px;
}
.form-icon{
    font-size: 20px;
    cursor: pointer;
}
.parent-custom-modal-container{
    min-height: 100%;
    /* background-color: #f8f9fa; */
}
.form-label{
    width: 120px;
}
.form-control:focus {
    border-color: #ccc !important;
    box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.05);
}

</style>

<script setup>
import { ref, watch, defineEmits, defineProps, nextTick, watchEffect, onMounted} from 'vue'
import ApiRequest from '../common/ApiConfig'
import { getUserAccess, ModalHelper, FormHelper, closeWaitBox, showWaitBox, errorMessageBox,FormValuesHelper, lookUpChangingValue, confirmationBox} from '../common/common'
import { useRoute } from 'vue-router'

const route = useRoute()
const userAccess = ref([])

watchEffect(async () =>{
    const response = await getUserAccess(route.query.code)

    if(response['error_message'].length > 0){
        modalClose()
        errorMessageBox(response['error_message'])
        closeWaitBox()
        return
    }

    for(const data of response['Access']){
        if(data.Code.toLowerCase() == 'open') continue 
        userAccess.value.push(data)
    }
})

const ModalAction = async (code) =>{
    if(code == 'new') await btnFormNew()
    else if(code == 'edit') await btnFormEdit()
    else if(code == 'delete') await btnDelete()
}

const emit = defineEmits(['close'])
const props = defineProps({
    modalTitle: String,
    form: Object,
    isModalHiding: Boolean,
    isEdit: Boolean,
    isView: Boolean,
    isNew: Boolean,
    savingUrl: String,
    dataById: String,
    deleteById: String
})

const formValues = ref({})
const Id = ref({})
const lookups = ref({})
const defaultTextValueForLookup = ref({})
// const dataId = ref(0)

const holdFormObj = ref({})
const isLoading = ref(true)
const otherParameter = ref([])

const isNewRef = ref(false)
const isViewRef = ref(false)
const isEditRef = ref(false)

const modalClose = () =>{
    isNewRef.value = false
    isViewRef.value = false
    isEditRef.value = false
    formValues.value = {}
    holdFormObj.value = {}
    Id.value = {}
    lookups.value = {}
    emit("close")
}

const loadDataById = async(url, id) =>{
    try {
        const res = await ApiRequest.get(`${url}?Id=${id}`)
        const response = res['data']
        if(response['error_message'].length > 0){
            closeWaitBox(response['error_message'])
            return
        }
        return response['record']
    } catch (error) {
        console.log(error)
    }
}

const btnFormNew = async () =>{
    await loadMasterForm(true, false, false)
}
const btnFormEdit = async()=>{
    await loadMasterForm(false, false, true)
}
const btnDelete = async() =>{
    confirmationBox('Are you sure, you want to delete this record', async() =>{
        showWaitBox('Deleting record...')
        const res = await ApiRequest.post(props.deleteById, {Ids: JSON.stringify([Id.value])})
        const response = res['data']

        if(response['error_message'].length > 0){
            errorMessageBox(response['error_message'])
            closeWaitBox()
            return
        }
        closeWaitBox()
        modalClose()
    })
}
const onChange = async(fieldForm) =>{
    try {
        isLoading.value = true 
        if(!fieldForm || !fieldForm.url) return 
        lookups.value = {}
        const lookup = await lookUpChangingValue(fieldForm.url, fieldForm.attribute)
        lookups.value[fieldForm.attribute] = lookup
        isLoading.value = false
    } 
    catch (err) {}
}

const selectedLookUpOption = (fieldName, item) =>{
    try {
        formValues.value[fieldName] = item.Id 
        defaultTextValueForLookup.value[fieldName] = item.Text
    } 
    catch (err) {
        console.log(err)
    }
}

const handleSubmit = ()=>{
    try {
        if(props.savingUrl){
            confirmationBox('Are you want to save this?', async() =>{
                showWaitBox('Saving.....')
                const payload = FormHelper(holdFormObj.value, formValues.value, Id.value)
                const res = await ApiRequest.post(props.savingUrl, {params: JSON.stringify(payload)})
                const response = res['data']
                
                if(response['error_message'].length > 0){
                    errorMessageBox(response['error_message'])
                    closeWaitBox()
                    return
                }

                Id.value = response['Id']
                await loadMasterForm(false, true, false)
                isViewRef.value = true 
                isEditRef.value = false
                isNewRef.value = false
                closeWaitBox()
            })
        }
        else{
            errorMessageBox("Error Saving")
        }
        
    } 
    catch (err) {
        console.log(err)
    }
}

const loadMasterForm = async (isNew, isView, isEdit) =>{
    try {
        showWaitBox('Loading data...')
        let result
        if(isView || isEdit){
            const record = await loadDataById(props.dataById, Id.value)
            result = await ModalHelper(props.form, isNew, isView, isEdit, record)
        }

        if(!isNew && (!result['form'] || !result)) {
            errorMessageBox(`Can't Load data`)
            modalClose()
            closeWaitBox()
            return
        }

        if(isView && props.dataById && props.form.Id.value !== 0){
            holdFormObj.value = {}
            await nextTick()
            holdFormObj.value = {...result.form }
            const formhelpervalues = FormValuesHelper(holdFormObj.value, result.form, isView, isEdit, isNew)
            formValues.value = {...formhelpervalues}
            if(result.lookupDefaultValue) defaultTextValueForLookup.value = result.lookupDefaultValue
            
            isViewRef.value = isView
            isNewRef.value = isNew
            isEditRef.value = isEdit 

        }
        else if(isNew){
            try {
                Id.value = 0
                holdFormObj.value = {}
                formValues.value = {}
                defaultTextValueForLookup.value = {}

                const result = await ModalHelper(props.form, isNew, isView, isEdit) || props.form.MasterForm
                if(!result) {
                    errorMessageBox(`Can't open form`)
                    modalClose()
                    closeWaitBox()
                }

                await nextTick()
                holdFormObj.value = {...result.form}
                const formhelpervalues = FormValuesHelper(formValues.value, result.form, isView, isEdit, isNew)
                formValues.value = {...formhelpervalues}
                isNewRef.value = isNew
                isViewRef.value = isView
                
            } catch (err) {}
        }
        else if(isEdit && props.dataById){
            holdFormObj.value = {}
            await nextTick()
            holdFormObj.value = {...result.form}
            const formHelperValues = FormValuesHelper(holdFormObj.value, result.form, isView, isEdit, isNew)
            formValues.value = {...formHelperValues}
            if(result.lookupDefaultValue) defaultTextValueForLookup.value = result.lookupDefaultValue

            isViewRef.value = isView
            isNewRef.value = isNew
            isEditRef.value = isEdit
        }

        closeWaitBox()
    } 
    catch (err) {
        console.log("component modal" + err + JSON.stringify({isNew, isEdit, isView}))
    }
}

watch(() =>[props.isNew, props.isView, props.isEdit],
    async([isNew, isView, isEdit])=>{
        try {
            Id.value = props.form.Id.value
            await loadMasterForm(isNew, isView, isEdit)
        } 
        catch (err) {
            console.log(err)
        }
    }, { immediate: true } // optional: runs once on mount
)



</script>
