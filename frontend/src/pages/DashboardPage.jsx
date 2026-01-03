export default function DashboardPage() {

  const user = JSON.parse(localStorage.getItem("user"));

  return (
    <>
      <h1>مرحباً {user?.name}</h1>
      <p>هذه لوحة التحكم الخاصة بنظام المدرسة</p>
    </>
  );
}