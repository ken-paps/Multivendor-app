export default function SecondaryButton({ type = 'button', className = '', disabled, children, ...props }) {
  return (
    <button {...props} type={type} className={`inline-flex items-center rounded-md bg-gray-100 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-md transition duration-150 ease-in-out hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 dark:border-gray-500 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-800 ${disabled && 'opacity-25'} ` + className} disabled={disabled}>
      {children}
    </button>
  )
}
