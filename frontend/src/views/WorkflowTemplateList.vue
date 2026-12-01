<template>
  <div class="card">
    <div class="card-header">{{ t('workflow.title') }}</div>
    <div class="card-body">
      <div v-if="error" class="alert alert-danger">{{ error }}</div>
      <form class="border rounded p-3 mb-4" @submit.prevent="save">
        <div class="mb-3">
          <label class="form-label">{{ t('workflow.name') }}</label>
          <input v-model.trim="form.name" class="form-control" maxlength="100" required />
        </div>
        <label class="form-label">{{ t('doc.commenters') }}</label>
        <ReviewerPicker v-model="form.reviewer_ids" :users="lookups.users" :exclude="form.final_approver_id ? [form.final_approver_id] : []" :approver-ids="lookups.approver_ids || []" />
        <div class="mt-3 mb-3">
          <label class="form-label">{{ t('doc.finalApprover') }}</label>
          <select v-model.number="form.final_approver_id" class="form-select" required>
            <option :value="null">{{ t('doc.chooseBoss') }}</option>
            <option v-for="user in approvers" :key="user.id" :value="user.id">{{ ln(user) }} — {{ ln(user.position) }}</option>
          </select>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-success" :disabled="busy">{{ form.id ? t('common.save') : t('common.add') }}</button>
          <button v-if="form.id" type="button" class="btn btn-secondary" @click="reset">{{ t('common.cancel') }}</button>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead><tr><th>{{ t('workflow.name') }}</th><th>{{ t('doc.commenters') }}</th><th>{{ t('doc.finalApprover') }}</th><th></th></tr></thead>
          <tbody>
            <tr v-for="template in templates" :key="template.id">
              <td>{{ template.name }}</td>
              <td>{{ template.reviewer_ids.map((id) => userName(id)).filter(Boolean).join(' → ') || t('doc.none') }}</td>
              <td>{{ userName(template.final_approver_id) }}</td>
              <td class="text-nowrap">
                <button class="btn btn-info btn-sm text-white me-1" @click="edit(template)">{{ t('common.edit') }}</button>
                <button class="btn btn-danger btn-sm" @click="remove(template)">{{ t('common.delete') }}</button>
              </td>
            </tr>
            <tr v-if="!templates.length"><td colspan="4" class="text-center text-muted">{{ t('common.noData') }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import http, { errorMessage } from '@/api/http'
import { useLookups } from '@/stores/lookups'
import { useToast } from '@/stores/toast'
import ReviewerPicker from '@/components/ReviewerPicker.vue'
import { ln } from '@/utils/helpers'

const { t } = useI18n()
const lookups = useLookups()
const toast = useToast()
const templates = ref([])
const busy = ref(false)
const error = ref('')
const form = reactive({ id: null, name: '', reviewer_ids: [], final_approver_id: null })
const approvers = computed(() => lookups.users.filter((user) => (lookups.approver_ids || []).includes(user.id)))

onMounted(load)

async function load() {
  error.value = ''
  try {
    await lookups.load(true)
    const { data } = await http.get('/workflow-templates')
    templates.value = data
  } catch (e) {
    error.value = errorMessage(e, t('common.error'))
  }
}

function userName(id) {
  const user = lookups.users.find((item) => item.id === Number(id))
  return user ? ln(user) : ''
}

function edit(template) {
  Object.assign(form, {
    id: template.id,
    name: template.name,
    reviewer_ids: template.reviewer_ids.map(Number),
    final_approver_id: Number(template.final_approver_id),
  })
}

function reset() {
  Object.assign(form, { id: null, name: '', reviewer_ids: [], final_approver_id: null })
  error.value = ''
}

async function save() {
  busy.value = true
  error.value = ''
  const payload = {
    name: form.name,
    reviewer_ids: form.reviewer_ids,
    final_approver_id: form.final_approver_id,
  }
  try {
    const { data } = form.id
      ? await http.put(`/workflow-templates/${form.id}`, payload)
      : await http.post('/workflow-templates', payload)
    if (form.id) templates.value = templates.value.map((item) => item.id === data.id ? data : item)
    else templates.value.push(data)
    toast.success(t('common.saved'))
    reset()
  } catch (e) {
    error.value = errorMessage(e, t('common.error'))
  } finally {
    busy.value = false
  }
}

async function remove(template) {
  if (!confirm(t('common.confirmDelete'))) return
  try {
    await http.delete(`/workflow-templates/${template.id}`)
    templates.value = templates.value.filter((item) => item.id !== template.id)
    if (form.id === template.id) reset()
    toast.success(t('common.deleted'))
  } catch (e) {
    error.value = errorMessage(e, t('common.error'))
  }
}
</script>
