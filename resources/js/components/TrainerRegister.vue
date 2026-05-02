<template>
  <div>
    <form @submit.prevent="submitForm">
      <div class="row">
        <div class="col-xl-6">
          <div class="login__form">
            <label class="form__label">First Name</label>
            <input
              class="common__login__input"
              type="text"
              v-model="formData.first_name"
              placeholder="First Name"
            />
            <span v-if="errors.first_name" class="error">{{ errors.first_name[0] }}</span>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="login__form">
            <label class="form__label">Last Name</label>
            <input
              class="common__login__input"
              type="text"
              v-model="formData.last_name"
              placeholder="Last Name"
            />
            <span v-if="errors.last_name" class="error">{{ errors.last_name[0] }}</span>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="login__form">
            <label class="form__label">Email</label>
            <input
              class="common__login__input"
              type="email"
              v-model="formData.email"
              placeholder="Your Email"
            />
            <span v-if="errors.email" class="error">{{ errors.email[0] }}</span>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="login__form">
            <label class="form__label">Phone</label>
            <input
              class="common__login__input"
              type="phone"
              v-model="formData.phone"
              placeholder="Phone"
            />
            <span v-if="errors.phone" class="error">{{ errors.phone[0] }}</span>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="login__form">
            <label class="form__label">Password</label>
            <input
              class="common__login__input"
              type="password"
              v-model="formData.password"
              placeholder="Password"
            />
            <span v-if="errors.password" class="error">{{ errors.password[0] }}</span>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="login__form">
            <label class="form__label">Re-Enter Password</label>
            <input
              class="common__login__input"
              type="password"
              v-model="formData.password_confirmation"
              placeholder="Re-Enter Password"
            />
            <span v-if="errors.password_confirmation" class="error">{{ errors.password_confirmation[0] }}</span>
          </div>
        </div>
      </div>

      <div class="login__form d-flex justify-content-between flex-wrap gap-2">
        <div class="form__check">
          <input
            id="accept_pp"
            type="checkbox"
            v-model="formData.acceptTerms"
          />
          <label for="accept_pp">Accept the Terms and Privacy Policy</label>
        </div>
      </div>

      <div class="login__button">
        <button class="default__button" type="submit" :disabled="loading">
          <span v-if="!loading">Sign Up</span>
          <span v-else>
            <i class="fas fa-spinner fa-spin"></i> Loading...
          </span>
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import axios from 'axios';
import { ref } from 'vue';
import Swal from 'sweetalert2';

export default {
  name: 'TrainerSignupForm',
  setup() {
    const formData = ref({
      first_name: '',
      last_name: '',
      email: '',
      phone: '',
      password: '',
      password_confirmation: '',
      acceptTerms: false,
    });

    // Initialize the errors object as a reactive ref
    const errors = ref({});
    const loading = ref(false); // Loading state

    const submitForm = async () => {
      if (formData.value.acceptTerms) {
        loading.value = true; // Set loading to true when submitting
        try {
          const response = await axios.post('/trainer-register', formData.value);
          Swal.fire({
            title: "Good job!",
            text: "Registration Successful! A verification link has been sent to your email. Please check your inbox to verify your email address.",
            icon: "success"
          });

          // Reset form data after successful submission
          Object.keys(formData.value).forEach(key => {
            formData.value[key] = key === 'acceptTerms' ? false : '';
          });

          loading.value = false; // Stop loading after success

          // Clear any previous errors
          errors.value = {};
        } catch (error) {
          loading.value = false; // Set loading back to false after request
          if (error.response && error.response.status === 422) {
            // Populate errors from server response
            errors.value = error.response.data.errors || {};
          } else {
            Swal.fire({
              icon: "error",
              title: "Oops...",
              text: "Registration failed. Please try again.",
            });
          }
        }
      } else {
        alert('Please accept the terms and conditions');
      }
    };

    return {
      formData,
      errors,
      submitForm,
      loading,
    };
  },
};
</script>

<style scoped>
.error {
  color: red;
  font-size: 14px;
}
.default__button .fa-spinner {
  margin-right: 8px;
}
</style>
