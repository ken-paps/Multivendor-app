import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import { Head } from '@inertiajs/react'
import DeleteUserForm from './Partials/DeleteUserForm'
import UpdatePasswordForm from './Partials/UpdatePasswordForm'
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm'
import VendorDetails from './Partials/VendorDetails'

export default function Edit({ mustVerifyEmail, status }) {
  return (
    <AuthenticatedLayout header={<h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Profile</h2>}>
      <Head title="Profile" />

      {/* <div className="py-12"> */}
      <div className="py-8">
        {/* <div className="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8"> */}
        <div className="mx-auto max-w-7xl grid grid-cols-1 md:grid-cols-3 gap-4 p-4">
          <div className="space-y-6 col-span-2">
            <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
              <UpdateProfileInformationForm mustVerifyEmail={mustVerifyEmail} status={status} className="max-w-xl" />
            </div>

            <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
              <UpdatePasswordForm className="max-w-xl" />
            </div>

            <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
              <DeleteUserForm className="max-w-xl" />
            </div>
          </div>
          <div className="md:col-span-1 md:mt-0 col-span-2 mt-2">
            <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
              <VendorDetails />
            </div>
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  )
}
