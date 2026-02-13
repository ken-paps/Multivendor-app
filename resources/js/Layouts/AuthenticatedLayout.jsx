import Navbar from '@/Components/App/Navbar'
import { usePage } from '@inertiajs/react'
import { useEffect, useRef, useState } from 'react'

export default function AuthenticatedLayout({ children }) {
  const props = usePage().props

  const [successMsg, setSuccessMsg] = useState([])
  const timeoutRefs = useRef({})

  useEffect(() => {
    if (props.success.message) {
      const newMsg = {
        ...props.success,
        id: props.success.time,
      }

      setSuccessMsg((prev) => [newMsg, ...prev])

      const timeoutId = setTimeout(() => {
        setSuccessMsg((prev) => prev.filter((msg) => msg.id !== newMsg.id))
        delete timeoutRefs.current[newMsg.id]
      }, 5000)

      timeoutRefs.current[newMsg.id] = timeoutId
    }
  }, [props.success])

  return (
    <div className="min-h-screen bg-gray-100 dark:bg-gray-900">
      <Navbar />

      {props.error && (
        <div className="container mx-auto px-8 mt-8">
          <div className="alert alert-error justify-center dark:text-red-900">{props.error}</div>
        </div>
      )}

      {successMsg.length > 0 && (
        <div className="toast toast-top toast-center z-[1000] mt-16">
          {successMsg.map((msg) => (
            <div className="alert alert-success" key={msg.id}>
              <span className='text-white'>{msg.message}</span>
            </div>
          ))}
        </div>
      )}

      <main>{children}</main>
    </div>
  )
}
