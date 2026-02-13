import InputError from '@/Components/Core/InputError'
import InputLabel from '@/Components/Core/InputLabel'
import Modal from '@/Components/Core/Modal'
import PrimaryButton from '@/Components/Core/PrimaryButton'
import SecondaryButton from '@/Components/Core/SecondaryButton'
import TextInput from '@/Components/Core/TextInput'
import { Textarea } from '@headlessui/react'
import { useForm, usePage } from '@inertiajs/react'
import { useState } from 'react'

export default function VendorDetails({ className = '' }) {
  const [showVendorConfirmation, setShowVendorConfirmation] = useState(false)
  const [successMsg, setSuccessMsg] = useState('')

  const user = usePage().props.auth.user
  const token = usePage().props.csrf_token

  const { data, setData, errors, post, processing, recentlySuccessful } = useForm({
    store_name: user.vendor?.store_name || user.name.toLowerCase().replace(/\s+/g, '-'),
    store_address: user.vendor?.store_address,
  })

  const onStoreNameChange = (e) => {
    setData('store_name', e.target.value.toLowerCase().replace(/\s+/g, '-'))
  }

  const becomeVendor = (e) => {
    e.preventDefault()

    post(route('vendor.store'), {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
        setSuccessMsg('You can now create and publish products.')
      },
      onError: (errors) => {
        console.error(errors)
      },
    })
  }

  const updateVendor = (e) => {
    e.preventDefault()

    post(route('vendor.store'), {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
        setSuccessMsg('Your details were updated.')
      },
      onError: (errors) => {
        console.error(errors)
      },
    })
  }

  const closeModal = () => {
    setShowVendorConfirmation(false)
  }

  return (
    <section className={className}>
      {recentlySuccessful && (
        <div className="toast toast-top toast-center">
          <div className="alert alert-success">
            <span>{successMsg}</span>
          </div>
        </div>
      )}

      <header>
        <h2 className="flex justify-between mb-8 text-lg font-medium text-gray-900 dark:text-gray-100">
          Vendor Details
          {user.vendor?.status === 'pending' && <span className="badge badge-warning dark:text-yellow-800">{user.vendor.status_label}</span>}
          {user.vendor?.status === 'rejected' && <span className="badge badge-error dark:text-red-800">{user.vendor.status_label}</span>}
          {user.vendor?.status === 'approved' && <span className="badge badge-success dark:text-green-800">{user.vendor.status_label}</span>}
        </h2>
      </header>

      <div>
        {!user.vendor && (
          <PrimaryButton onClick={(e) => setShowVendorConfirmation(true)} disabled={processing}>
            Become a vendor
          </PrimaryButton>
        )}
        {user.vendor && (
          <>
            <form onSubmit={updateVendor}>
              <div className="mb-4">
                <InputLabel htmlFor="store_name" value={'Store Name'} />
                <TextInput id="store_name" className="mt-1 block w-full" value={data.store_name} onChange={onStoreNameChange} required isFocused autoComplete="store_name" />

                <InputError className="mt-2" message={errors.store_name} />
              </div>
              <div className="mb-4">
                <InputLabel htmlFor="name" value={'Store Address'} />
                <Textarea className="textarea textarea-bordered w-full dark:bg-gray-900 rounded-md mt-1" value={data.store_address} onChange={(e) => setData('store_address', e.target.value)} placeholder="Enter your store address" />

                <InputError className="mt-2" message={errors.store_address} />
              </div>
              <div className="flex items-center gap-4">
                <PrimaryButton disabled={processing}>Update</PrimaryButton>
              </div>
            </form>

            {/* <form method="post" className="my-8">
              <input type="hidden" name="_token" value={token} />
              {user.stripe_account_active && <div className="text-center text-gray-600 my-4 text-sm">You are successfully connected to stripe</div>}
              <button className="btn btn-primary w-full" disabled={user.stripe_account_active}>
                Connect to stripe
              </button>
            </form> */}
          </>
        )}
      </div>

      <Modal show={showVendorConfirmation} onClose={closeModal}>
        <form onSubmit={becomeVendor} className="p-8">
          <h2 className="text-lg font-medium text-gray-900 dark:text-gray-100">Are you sure you want to become a vendor?</h2>

          <div className="mt-6 flex justify-end">
            <SecondaryButton onClick={closeModal}>Cancel</SecondaryButton>
            <PrimaryButton className="ms-3" disabled={processing}>
              Confirm
            </PrimaryButton>
          </div>
        </form>
      </Modal>
    </section>
  )
}
