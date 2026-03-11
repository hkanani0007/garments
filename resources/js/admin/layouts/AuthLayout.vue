<template>
  <div class="flex min-h-screen bg-[#0f0f0f]" style="font-family: 'Poppins', sans-serif;">
    <!-- Left Section (Brand Section) -->
    <div class="hidden lg:flex lg:w-1/2 relative items-center justify-center overflow-hidden">
      <!-- Apparel background image -->
      <img :src="'/banner.jpg'" alt="Brand Banner" class="absolute inset-0 w-full h-full object-cover opacity-60" />
      <!-- Dark overlay gradient -->
      <div class="absolute inset-0 bg-gradient-to-br from-black/90 via-[#161616]/80 to-black/90"></div>
      
      <div class="relative z-10 text-center px-12 mt-10 flex flex-col items-center">
        <!-- Logo -->
        <img :src="'/logo (3).png'" alt="SYUT1H Apparel Logo" class="brand-logo mb-10 drop-shadow-2xl" />
        
        <!-- Title -->
        <h2 class="brand-title text-white tracking-wide" style="font-family: 'Playfair Display', serif;">Beautiful Mention</h2>
        <!-- Subtitle -->
        <p class="brand-subtitle mt-4 font-light text-[#E8B7A1]">Luxury Apparel Management Portal</p>
      </div>
    </div>

    <!-- Right Section (Login Panel) -->
    <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-6 relative login-section bg-[#0f0f0f]">
      <!-- Radial Gradient Background -->
      <div class="absolute inset-0" style="background: radial-gradient(circle at top, #1a1a1a, #0b0b0b);"></div>
      
      <!-- Mobile Logo -->
      <div class="text-center mb-10 lg:hidden relative z-10">
        <img :src="'/logo (3).png'" alt="Logo" class="mx-auto h-24 mb-6 drop-shadow-md" />
        <h1 class="brand-title-mobile text-white" style="font-family: 'Playfair Display', serif;">Beautiful Mention</h1>
        <p class="text-[#E8B7A1] mt-2 text-sm">Luxury Apparel Management Portal</p>
      </div>

      <!-- Login Panel Container -->
      <div class="relative z-10 w-full max-w-[420px] login-card">
        <router-view />
      </div>

      <!-- Footer -->
      <div class="absolute bottom-8 w-full text-center z-10">
        <p class="text-[14px] text-[#8A8A8A]">&copy; {{ new Date().getFullYear() }} Beautiful Mention. All rights reserved.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

<style scoped>
/* Responsive Font & Logo Sizes as per spec */
.brand-logo {
  width: 220px;
  height: auto;
  opacity: 0;
  animation: fade-in 0.8s forwards ease-out;
}

.brand-title {
  font-size: 48px;
  line-height: 1.2;
  opacity: 0;
  transform: translateY(20px);
  animation: fade-in-up 0.8s forwards ease-out 0.3s;
}

.brand-subtitle {
  font-size: 20px;
  opacity: 0;
  transform: translateY(20px);
  animation: fade-in-up 0.8s forwards ease-out 0.5s;
}

.login-card {
  background: rgba(25, 25, 25, 0.9);
  border-radius: 18px;
  padding: 40px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.05);
  opacity: 0;
  transform: translateY(30px);
  animation: slide-up 0.6s forwards ease-out 0.2s;
}

.brand-title-mobile {
  font-size: 28px;
}

@media (max-width: 1024px) {
  .brand-logo {
    width: 180px;
  }
  .brand-title {
    font-size: 36px;
  }
}

@media (max-width: 768px) {
  .brand-logo {
    width: 150px;
  }
}

/* Animations */
@keyframes fade-in {
  to {
    opacity: 1;
  }
}

@keyframes fade-in-up {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slide-up {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Global inputs for the auth form rendered within card */
:deep(input) {
  background: #1e1e1e !important;
  border: 1px solid #333 !important;
  color: #fff !important;
  border-radius: 12px !important;
  padding-top: 14px !important;
  padding-bottom: 14px !important;
  padding-right: 16px;
  padding-left: 16px;
  transition: all 0.3s ease !important;
  width: 100%;
}

:deep(input:focus) {
  border-color: #C87B63 !important;
  box-shadow: 0 0 8px rgba(200, 123, 99, 0.4) !important;
  outline: none !important;
}

:deep(input::placeholder) {
  color: #666 !important;
}

:deep(.error-text) {
  color: #E6A97A !important;
}

:deep(button[type="submit"]) {
  background: linear-gradient(135deg, #E8B7A1, #C87B63) !important;
  color: #fff !important;
  height: 50px !important;
  border-radius: 12px !important;
  font-weight: 600 !important;
  font-family: 'Poppins', sans-serif !important;
  border: none !important;
  transition: all 0.4s ease !important;
  width: 100% !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  cursor: pointer;
  margin-top: 24px;
}

:deep(button[type="submit"]:hover:not(:disabled)) {
  background: linear-gradient(135deg, #F2C1A9, #D98C74) !important;
  box-shadow: 0 8px 20px rgba(200, 123, 99, 0.4) !important;
  transform: translateY(-2px) !important;
}

:deep(button[type="submit"]:disabled) {
  opacity: 0.7;
  cursor: not-allowed;
}

:deep(.heading-text) {
  color: #F5D6C6 !important;
  font-family: 'Playfair Display', serif !important;
  font-size: 32px !important;
  font-weight: 700 !important;
  margin-bottom: 8px !important;
  letter-spacing: 0.5px;
}

:deep(.subheading-text) {
  color: #BFAAA0 !important;
  font-size: 15px !important;
  font-weight: 400 !important;
}

:deep(label) {
  color: #E2E2E2 !important;
  font-size: 14px !important;
  font-weight: 500 !important;
  margin-bottom: 8px !important;
  display: block;
}
</style>
