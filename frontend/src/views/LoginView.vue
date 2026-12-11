<template>
  <div class="lg-page" data-bs-theme="light">
    <!-- ===== Left: illustration ===== -->
    <section class="lg-hero d-none d-lg-flex">
      <div class="lg-hero-inner">
        <div class="lg-stage">
          <div class="lg-blob"></div>

          <!-- Center: app window -->
          <div class="lg-window">
            <div class="lg-window-bar"><i></i><i></i><i></i></div>
            <div class="lg-window-body">
              <aside class="lg-win-side">
                <div class="lg-win-brand">
                  <img :src="logo" alt="" />
                  <span>{{ appName }}</span>
                </div>
                <div class="lg-win-nav active"><i class="bi bi-speedometer2"></i></div>
                <div class="lg-win-nav"><i class="bi bi-inbox"></i></div>
                <div class="lg-win-nav"><i class="bi bi-folder2-open"></i></div>
                <div class="lg-win-nav"><i class="bi bi-diagram-3"></i></div>
                <div class="lg-win-nav"><i class="bi bi-people"></i></div>
              </aside>
              <div class="lg-win-main">
                <div class="lg-stats">
                  <div class="lg-stat c-blue"><i class="bi bi-box-arrow-in-down"></i><b>128</b><small>{{ t('auth.heroIncoming') }}</small></div>
                  <div class="lg-stat c-teal"><i class="bi bi-box-arrow-up"></i><b>86</b><small>{{ t('auth.heroOutgoing') }}</small></div>
                  <div class="lg-stat c-amber"><i class="bi bi-hourglass-split"></i><b>7</b><small>{{ t('auth.heroPending') }}</small></div>
                </div>
                <div class="lg-chart">
                  <span v-for="(h, i) in bars" :key="i" :style="{ height: h + '%' }"></span>
                </div>
                <div class="lg-lines"><span></span><span></span><span class="short"></span></div>
              </div>
            </div>
          </div>

          <!-- Floating: inbox -->
          <div class="lg-card lg-card-inbox">
            <div class="lg-card-head">
              <span>{{ t('auth.heroInbox') }}</span>
              <span class="lg-pill c-blue">3</span>
            </div>
            <div class="lg-doc">
              <span class="lg-doc-ico c-red"><i class="bi bi-file-earmark-pdf"></i></span>
              <div><b></b><small></small></div>
              <span class="lg-dot c-amber"></span>
            </div>
            <div class="lg-doc">
              <span class="lg-doc-ico c-blue"><i class="bi bi-file-earmark-word"></i></span>
              <div><b class="w2"></b><small></small></div>
              <span class="lg-dot c-green"></span>
            </div>
            <div class="lg-doc">
              <span class="lg-doc-ico c-teal"><i class="bi bi-envelope-paper"></i></span>
              <div><b class="w3"></b><small></small></div>
              <span class="lg-dot c-green"></span>
            </div>
          </div>

          <!-- Floating: workflow -->
          <div class="lg-card lg-card-flow">
            <div class="lg-card-head"><span>{{ t('auth.heroWorkflow') }}</span><i class="bi bi-diagram-3 text-primary"></i></div>
            <div class="lg-step done"><span><i class="bi bi-check-lg"></i></span><em>{{ t('auth.heroDraft') }}</em></div>
            <div class="lg-step done"><span><i class="bi bi-check-lg"></i></span><em>{{ t('auth.heroApproved') }}</em></div>
            <div class="lg-step now"><span><i class="bi bi-three-dots"></i></span><em>{{ t('auth.heroPending') }}</em></div>
          </div>

          <!-- Floating: stamp -->
          <div class="lg-card lg-card-stamp">
            <span class="lg-stamp"><i class="bi bi-patch-check-fill"></i></span>
            <div><b>{{ t('auth.heroApproved') }}</b><small>{{ t('auth.heroToday') }} · 09:30</small></div>
          </div>
        </div>

        <div class="lg-hero-text">
          <h2>{{ t('auth.heroTitle') }}</h2>
          <p>{{ t('auth.heroText') }}</p>
        </div>
      </div>
    </section>

    <!-- ===== Right: form ===== -->
    <section class="lg-panel">
      <div class="lg-lang"><LanguageSwitch /></div>

      <div class="lg-form-wrap">
        <div class="text-center mb-4">
          <img :src="logo" class="lg-logo" :alt="appName" />
          <h1 class="lg-title">{{ t('app.fullName') }}</h1>
          <p class="lg-sub">{{ needCode ? t('auth.codeTitle') : t('auth.subtitle') }}</p>
        </div>

        <form novalidate @submit.prevent="submit">
          <div v-if="error" class="alert alert-danger d-flex align-items-center gap-2 py-2 small">
            <i class="bi bi-exclamation-circle"></i><span>{{ error }}</span>
          </div>

          <template v-if="!needCode">
            <div class="mb-3">
              <label for="lg-email" class="lg-label">{{ t('auth.emailOrUsername') }}</label>
              <div class="lg-field">
                <i class="bi bi-person lg-field-ico"></i>
                <input
                  id="lg-email" v-model="email" type="text" class="form-control" autocomplete="username"
                  :placeholder="t('auth.emailPlaceholder')" required autofocus
                />
              </div>
            </div>
            <div class="mb-3">
              <label for="lg-pass" class="lg-label">{{ t('auth.password') }}</label>
              <div class="lg-field">
                <i class="bi bi-lock lg-field-ico"></i>
                <input
                  id="lg-pass" v-model="password" :type="showPass ? 'text' : 'password'" class="form-control has-toggle"
                  autocomplete="current-password" :placeholder="t('auth.passwordPlaceholder')" required
                />
                <button
                  type="button" class="lg-eye" :aria-label="showPass ? t('auth.hidePassword') : t('auth.showPassword')"
                  :title="showPass ? t('auth.hidePassword') : t('auth.showPassword')" @click="showPass = !showPass"
                >
                  <i :class="showPass ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                </button>
              </div>
            </div>
            <label class="form-check mb-4">
              <input v-model="remember" type="checkbox" class="form-check-input" />
              <span class="form-check-label">{{ t('auth.remember') }}</span>
            </label>
          </template>

          <div v-else class="mb-4">
            <label for="lg-code" class="lg-label">{{ t('auth.codeHint') }}</label>
            <div class="lg-field">
              <i class="bi bi-shield-lock lg-field-ico"></i>
              <input
                id="lg-code" ref="codeInput" v-model="code" class="form-control lg-code" inputmode="numeric"
                autocomplete="one-time-code" maxlength="6" placeholder="••••••" required
              />
            </div>
            <a href="#" class="small d-inline-block mt-2" @click.prevent="needCode = false; code = ''">
              <i class="bi bi-arrow-left"></i> {{ t('common.back') }}
            </a>
          </div>

          <button class="btn lg-btn w-100" :disabled="busy">
            <span v-if="busy" class="spinner-border spinner-border-sm me-2"></span>{{ t('auth.login') }}
          </button>

          <p class="lg-forgot"><i class="bi bi-info-circle me-1"></i>{{ t('auth.forgot') }}</p>
        </form>
      </div>

      <footer class="lg-foot">© {{ year }} {{ appName }}. {{ t('app.rights') }}</footer>
    </section>
  </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useAuth } from '@/stores/auth'
import { useLookups } from '@/stores/lookups'
import { errorMessage } from '@/api/http'
import LanguageSwitch from '@/components/LanguageSwitch.vue'
import appLogo from '@/assets/odf-logo.png'

const { t } = useI18n()
const auth = useAuth()
const lookups = useLookups()
const router = useRouter()
const route = useRoute()

const email = ref('')
const password = ref('')
const remember = ref(false)
const showPass = ref(false)
const busy = ref(false)
const error = ref('')
const needCode = ref(false)
const code = ref('')
const codeInput = ref(null)

const logo = computed(() => lookups.branding.logo_url || appLogo)
const appName = computed(() => lookups.branding.app_name || 'ODF')
const year = new Date().getFullYear()
const bars = [40, 65, 50, 80, 60, 90, 72]

onMounted(() => lookups.loadBranding())

async function submit() {
  if (busy.value) return
  busy.value = true
  error.value = ''
  try {
    const res = await auth.login(email.value, password.value, remember.value, needCode.value ? code.value : null)
    if (res.twoFactor) {
      needCode.value = true
      await nextTick()
      codeInput.value?.focus()
      return
    }
    router.push(route.query.redirect || '/dashboard')
  } catch (e) {
    error.value = errorMessage(e, t('auth.failed'))
  } finally {
    busy.value = false
  }
}
</script>

<style scoped>
.lg-page {
  --lg-primary: #4353e0;
  --lg-primary-dark: #3542c4;
  --lg-ink: #1e2a44;
  --lg-muted: #6b7690;
  --lg-line: #dfe3ec;
  display: flex; min-height: 100vh; background: #f6f7fb; color: var(--lg-ink);
}

/* ---------- Hero ---------- */
.lg-hero { flex: 1 1 auto; align-items: center; justify-content: center; padding: 48px; overflow: hidden; }
.lg-hero-inner { width: 100%; max-width: 760px; }
.lg-stage { position: relative; height: 460px; }
.lg-blob {
  position: absolute; inset: 40px 70px 10px; border-radius: 48% 52% 46% 54% / 55% 48% 52% 45%;
  background: radial-gradient(circle at 30% 30%, #dfe9fb, #cfe0ee 60%, #c7dde6);
}

.lg-window {
  position: absolute; left: 50%; top: 52%; transform: translate(-50%, -50%);
  width: 420px; background: #24324f; border-radius: 16px; padding: 10px; box-shadow: 0 30px 60px -20px rgba(30, 42, 68, .45);
}
.lg-window-bar { display: flex; gap: 5px; padding: 0 4px 8px; }
.lg-window-bar i { width: 8px; height: 8px; border-radius: 50%; background: #4b5a7a; }
.lg-window-body { display: flex; background: #fff; border-radius: 10px; overflow: hidden; height: 230px; }
.lg-win-side { width: 86px; background: #2f8f8a; padding: 10px 8px; display: flex; flex-direction: column; gap: 6px; }
.lg-win-brand { display: flex; align-items: center; gap: 5px; background: #fff; border-radius: 8px; padding: 4px 6px; margin-bottom: 6px; }
.lg-win-brand img { width: 18px; height: 18px; object-fit: contain; }
.lg-win-brand span { font-size: 11px; font-weight: 700; color: var(--lg-ink); }
.lg-win-nav { color: #d7f0ee; font-size: 14px; padding: 4px 8px; border-radius: 6px; }
.lg-win-nav.active { background: rgba(255, 255, 255, .22); color: #fff; }
.lg-win-main { flex: 1; padding: 12px; display: flex; flex-direction: column; gap: 10px; }
.lg-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; }
.lg-stat { border-radius: 8px; padding: 6px; display: flex; flex-direction: column; line-height: 1.15; }
.lg-stat i { font-size: 12px; }
.lg-stat b { font-size: 15px; color: var(--lg-ink); }
.lg-stat small { font-size: 9px; color: var(--lg-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.lg-chart { flex: 1; display: flex; align-items: flex-end; gap: 8px; padding: 6px 4px 0; border-bottom: 1px solid var(--lg-line); }
.lg-chart span { flex: 1; border-radius: 4px 4px 0 0; background: linear-gradient(#6c7cf0, #4353e0); opacity: .85; }
.lg-chart span:nth-child(even) { background: linear-gradient(#5cc2b8, #2f8f8a); }
.lg-lines { display: flex; flex-direction: column; gap: 5px; }
.lg-lines span { height: 6px; border-radius: 3px; background: #e9edf4; }
.lg-lines .short { width: 60%; }

.lg-card {
  position: absolute; background: #fff; border-radius: 14px; padding: 14px;
  box-shadow: 0 18px 40px -18px rgba(30, 42, 68, .35); animation: lg-float 6s ease-in-out infinite;
}
.lg-card-head { display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 13px; margin-bottom: 10px; }
.lg-card-inbox { left: 0; top: 30px; width: 220px; }
.lg-card-flow { right: 0; top: 0; width: 200px; animation-delay: -2s; }
.lg-card-stamp { right: 30px; bottom: 20px; display: flex; align-items: center; gap: 10px; padding: 10px 14px; animation-delay: -4s; }

.lg-doc { display: flex; align-items: center; gap: 8px; padding: 6px 0; }
.lg-doc + .lg-doc { border-top: 1px dashed var(--lg-line); }
.lg-doc > div { flex: 1; display: flex; flex-direction: column; gap: 4px; }
.lg-doc b { height: 7px; width: 80%; border-radius: 4px; background: #c9d0de; }
.lg-doc b.w2 { width: 65%; } .lg-doc b.w3 { width: 72%; }
.lg-doc small { height: 5px; width: 40%; border-radius: 3px; background: #e7eaf1; }
.lg-doc-ico { width: 26px; height: 26px; border-radius: 6px; display: grid; place-items: center; font-size: 13px; }
.lg-dot { width: 8px; height: 8px; border-radius: 50%; }

.lg-step { display: flex; align-items: center; gap: 10px; position: relative; padding: 5px 0; font-size: 12px; }
.lg-step span { width: 22px; height: 22px; border-radius: 50%; display: grid; place-items: center; font-size: 12px; z-index: 1; }
.lg-step em { font-style: normal; color: var(--lg-muted); }
.lg-step.done span { background: #22a06b; color: #fff; }
.lg-step.now span { background: #fff4dc; color: #c98a0c; box-shadow: 0 0 0 3px #fde9b8; }
.lg-step.now em { color: var(--lg-ink); font-weight: 600; }
.lg-step:not(:last-child)::after { content: ''; position: absolute; left: 10px; top: 26px; height: 14px; border-left: 2px solid #b7e2cf; }

.lg-stamp { width: 34px; height: 34px; border-radius: 10px; background: #e6f6ee; color: #22a06b; display: grid; place-items: center; font-size: 18px; }
.lg-card-stamp b { display: block; font-size: 13px; }
.lg-card-stamp small { color: var(--lg-muted); font-size: 11px; }

.lg-pill { font-size: 11px; padding: 1px 8px; border-radius: 999px; }
.c-blue { background: #e8ecff; color: #4353e0; }
.c-teal { background: #e2f4f2; color: #2f8f8a; }
.c-amber { background: #fff4dc; color: #c98a0c; }
.c-red { background: #fde8e8; color: #d64545; }
.lg-dot.c-amber { background: #f0b232; } .lg-dot.c-green { background: #22a06b; }

.lg-hero-text { text-align: center; max-width: 520px; margin: 28px auto 0; }
.lg-hero-text h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 8px; }
.lg-hero-text p { color: var(--lg-muted); margin: 0; }

@keyframes lg-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
@media (prefers-reduced-motion: reduce) { .lg-card { animation: none; } }

/* ---------- Panel ---------- */
.lg-panel {
  flex: 0 0 520px; max-width: 100%; background: #fff; position: relative;
  display: flex; flex-direction: column; justify-content: center; padding: 48px 56px 24px;
  box-shadow: -10px 0 40px -20px rgba(30, 42, 68, .18);
}
.lg-lang { position: absolute; top: 16px; right: 16px; }
.lg-form-wrap { width: 100%; max-width: 400px; margin: auto; }
.lg-logo { width: 104px; height: 104px; object-fit: contain; margin-bottom: 16px; }
.lg-title { font-size: 1.45rem; font-weight: 700; line-height: 1.5; margin: 0 0 4px; }
.lg-sub { color: var(--lg-muted); margin: 0; }

.lg-label { font-weight: 600; font-size: .95rem; margin-bottom: 6px; display: block; }
.lg-field { position: relative; }
.lg-field .form-control {
  height: 52px; border-radius: 12px; border: 1px solid var(--lg-line); background: #f9fafc; padding-left: 44px; font-size: 1rem;
  transition: border-color .15s, box-shadow .15s, background .15s;
}
.lg-field .form-control.has-toggle { padding-right: 48px; }
.lg-field .form-control:focus { background: #fff; border-color: var(--lg-primary); box-shadow: 0 0 0 4px rgba(67, 83, 224, .12); }
.lg-field .form-control::placeholder { color: #a2aabb; }
.lg-field-ico { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #8e97ab; font-size: 1.05rem; pointer-events: none; }
.lg-field:focus-within .lg-field-ico { color: var(--lg-primary); }
.lg-eye {
  position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 40px; height: 40px;
  border: 0; background: transparent; color: #8e97ab; border-radius: 8px;
}
.lg-eye:hover { color: var(--lg-ink); background: #eef0f6; }
.lg-code { text-align: center; font-size: 1.5rem; letter-spacing: .5em; }

.form-check-input:checked { background-color: var(--lg-primary); border-color: var(--lg-primary); }

.lg-btn {
  height: 52px; border-radius: 12px; background: var(--lg-primary); color: #fff; font-weight: 600; font-size: 1.05rem;
  box-shadow: 0 10px 20px -10px rgba(67, 83, 224, .7); transition: background .15s, transform .05s;
}
.lg-btn:hover, .lg-btn:focus-visible { background: var(--lg-primary-dark); color: #fff; }
.lg-btn:active { transform: translateY(1px); }
.lg-btn:disabled { background: var(--lg-primary); color: #fff; opacity: .7; }

.lg-forgot { text-align: center; color: var(--lg-muted); font-size: .875rem; margin: 20px 0 0; }
.lg-foot { text-align: center; color: #a2aabb; font-size: .8rem; margin-top: 32px; }

@media (max-width: 1199.98px) { .lg-panel { flex-basis: 460px; padding: 48px 40px 24px; } }
@media (max-width: 991.98px) {
  .lg-page { background: linear-gradient(160deg, #eef1fb, #e3eef3); }
  .lg-panel { flex: 1 1 auto; background: transparent; box-shadow: none; padding: 72px 20px 20px; }
  .lg-form-wrap { background: #fff; border-radius: 20px; padding: 32px 24px; box-shadow: 0 20px 50px -25px rgba(30, 42, 68, .35); }
}
</style>
