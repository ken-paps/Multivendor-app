import { Link, usePage } from '@inertiajs/react'
import ApplicationLogo from './ApplicationLogo'
import NavLink from '../Core/NavLink'
import Dropdown from '../Core/Dropdown'
import { useState } from 'react'
import ResponsiveNavLink from '../Core/ResponsiveNavLink'
import SecondaryButton from '../Core/SecondaryButton'
import PrimaryButton from '../Core/PrimaryButton'
import Cart from './Cart'

export default function Navbar() {
  const user = usePage().props.auth.user
  const departments = usePage().props.departments
  const [showingNavigationDropdown, setShowingNavigationDropdown] = useState(false)

  return (
    <nav className="border-b border-gray-100 bg-white dark:border-gray-700 dark:bg-gray-800">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="flex h-16 justify-between">
          <div className="flex">
            <div className="flex shrink-0 items-center">
              <Link href="/">
                <ApplicationLogo />
              </Link>
            </div>

            <div className="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
              {user ? (
                <>
                  <NavLink href={route('dashboard')} active={route().current('dashboard')}>
                    Dashboard
                  </NavLink>
                  {departments.map((department) => (
                    <NavLink href={route('product.department', department.slug)} active={route().current('product.department', department.slug)} key={department.id}>
                      {department.name}
                    </NavLink>
                  ))}
                </>
              ) : (
                <>
                  {departments.map((department) => (
                    <NavLink href={route('product.department', department.slug)} active={route().current('product.department', department.slug)} key={department.id}>
                      {department.name}
                    </NavLink>
                  ))}
                </>
              )}
            </div>
          </div>

          <div className="hidden sm:ms-6 sm:flex sm:items-center">
            <div className="relative gap-3 flex ms-3 items-center">
              {/* Cart */}
              <Cart />

              {user ? (
                <Dropdown>
                  <Dropdown.Trigger>
                    <span className="inline-flex rounded-md">
                      <button type="button" className="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none dark:bg-gray-800 dark:text-gray-400 dark:hover:text-gray-300">
                        {user && user.name}

                        <svg className="-me-0.5 ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                          <path fillRule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clipRule="evenodd" />
                        </svg>
                      </button>
                    </span>
                  </Dropdown.Trigger>

                  <Dropdown.Content>
                    <Dropdown.Link href={route('profile.edit')}>Profile</Dropdown.Link>
                    <Dropdown.Link href={route('logout')} method="post" as="button">
                      Log Out
                    </Dropdown.Link>
                  </Dropdown.Content>
                </Dropdown>
              ) : (
                <div className="gap-4 flex items-center">
                  <Link href={route('login')}>
                    <SecondaryButton>Login</SecondaryButton>
                  </Link>
                  <Link href={route('register')}>
                    <PrimaryButton>Register</PrimaryButton>
                  </Link>
                </div>
              )}
            </div>
          </div>

          <div className="-me-2 flex items-center sm:hidden">
            <button onClick={() => setShowingNavigationDropdown((previousState) => !previousState)} className="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none dark:text-gray-500 dark:hover:bg-gray-900 dark:hover:text-gray-400 dark:focus:bg-gray-900 dark:focus:text-gray-400">
              <svg className="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path className={!showingNavigationDropdown ? 'inline-flex' : 'hidden'} strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16M4 18h16" />
                <path className={showingNavigationDropdown ? 'inline-flex' : 'hidden'} strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <div className={(showingNavigationDropdown ? 'block' : 'hidden') + ' sm:hidden'}>
        <div className="space-y-1 pb-3 pt-2">
          {user ? (
            <>
              <ResponsiveNavLink href={route('dashboard')} active={route().current('dashboard')}>
                Dashboard
              </ResponsiveNavLink>
              {departments.map((department) => (
                <ResponsiveNavLink href={route('product.department', department.slug)} active={route().current('product.department', department.slug)} key={department.id}>
                  {department.name}
                </ResponsiveNavLink>
              ))}
            </>
          ) : (
            <>
              {departments.map((department) => (
                <ResponsiveNavLink href={route('product.department', department.slug)} active={route().current('product.department', department.slug)} key={department.id}>
                  {department.name}
                </ResponsiveNavLink>
              ))}
            </>
          )}
        </div>

        <div className="border-t border-gray-200 pb-1 pt-4 dark:border-gray-600">
          {/* Cart */}
          <div className="flex w-full py-2 pe-4 ps-3 border-transparent text-gray-600 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800 focus:border-gray-300 focus:bg-gray-50 focus:text-gray-800 dark:text-gray-400 dark:hover:border-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200 dark:focus:border-gray-600 dark:focus:bg-gray-700 dark:focus:text-gray-200">
            <Cart />
          </div>

          {user ? (
            <>
              <div className="px-4">
                <div className="text-base font-medium text-gray-800 dark:text-gray-200">{user.name}</div>
                <div className="text-sm font-medium text-gray-500">{user.email}</div>
              </div>

              <div className="mt-3 space-y-1">
                <ResponsiveNavLink href={route('profile.edit')}>Profile</ResponsiveNavLink>
                <ResponsiveNavLink method="post" href={route('logout')} as="button">
                  Log Out
                </ResponsiveNavLink>
              </div>
            </>
          ) : (
            <div>
              <ResponsiveNavLink href={route('login')}>Login</ResponsiveNavLink>
              <ResponsiveNavLink href={route('register')}>Register</ResponsiveNavLink>
            </div>
          )}
        </div>
      </div>
    </nav>
  )
}
