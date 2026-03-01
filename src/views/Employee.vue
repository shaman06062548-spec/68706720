<template>
  <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="text-primary">ข้อมูลพนักงาน</h2>
      <a class="btn btn-success" href="/add_employees" role="button">
        <i class="bi bi-plus-circle"></i> Add+
      </a>
    </div>
    
    <div class="table-responsive">
      <table class="table table-hover table-bordered shadow-sm">
        <thead class="table-dark">
          <tr>
            <th class="text-center">รูปภาพ</th>
            <th>รหัส</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th >ที่อยู่</th>
            <th>เบอร์โทร</th>
            <th>แก้ไข/ลบ</th>
          </tr>
        </thead>
        <tbody>
        <tr v-for="employee in employees" :key="employee.emp_id">
          <td class="text-center" style="width: 120px;">
  <img 
    v-if="employee.image" 
    :src="'http://127.168.72.1/final_68706720/uploads/' + employee.image"
    alt="Employee Photo"
    class="rounded border shadow-sm"
    style="width: 80px; height: 80px; object-fit: cover;"
    @error="setDefaultImage"
  >

</td>
          <td>{{ employee.emp_id }}</td>
          <td>{{ employee.first_name }}</td>
          <td>{{ employee.last_name }}</td>
          <td>{{ employee.address }}</td>
          <td>{{ employee.phone }}</td>

          <td>
            <button class="btn btn-warning btn-sm" @click="openEditModal(employee)">
              แก้ไข
            </button>
            |
            <button class="btn btn-danger btn-sm" @click="deleteEmployee(employee.emp_id)">
              ลบ
            </button>
          </td>
        </tr>
      </tbody>
      </table>
    </div>

    <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="mt-2">กำลังโหลดข้อมูล...</p>
    </div>

    <div v-if="error" class="alert alert-danger shadow-sm" role="alert">
      <strong>เกิดข้อผิดพลาด:</strong> {{ error }}
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from "vue";

export default {
  name: "EmployeeList",
  setup() {
    const employees = ref([]);
    const loading = ref(true);
    const error = ref(null);

    const fetchemployees = async () => {
      try {
        const response = await fetch("http://127.168.72.1/final_68706720/php/show_employees.php");
        if (!response.ok) {
          throw new Error("ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้ (HTTP " + response.status + ")");
        }
        const data = await response.json();
        employees.value = data;
      } catch (err) {
        error.value = "เกิดปัญหาในการดึงข้อมูล: " + err.message;
      } finally {
        loading.value = false;
      }
    };

    onMounted(fetchemployees);

    return { employees, loading, error };
  }
};
</script>

<style scoped>

.table thead th {
  font-weight: 500;
  white-space: nowrap;
}
.badge {
  font-weight: normal;
}
</style>