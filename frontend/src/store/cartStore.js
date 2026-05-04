import { create } from 'zustand'
import { devtools, persist } from 'zustand/middleware'
import axios from 'axios'
import toast from 'react-hot-toast'

export const useCartStore = create(
  devtools(
    persist(
      (set, get) => ({
        // State
        cart: [],
        wishlist: [],
        cartCount: 0,
        wishlistCount: 0,
        loading: false,

        // Actions
        fetchCartCount: async () => {
          try {
            const { data } = await axios.get('/pages/get_cart_count.php')
            set({ cartCount: data.count })
          } catch (error) {
            console.error('Failed to fetch cart count:', error)
          }
        },

        addToCart: async (productId, quantity = 1) => {
          set({ loading: true })
          try {
            const { data } = await axios.get(`/pages/add_to_cart.php?id=${productId}&quantity=${quantity}`)
            if (data.success) {
              set({ 
                cartCount: data.cart_count 
              })
              toast.success(data.message)
            } else {
              toast.error(data.message)
            }
          } catch (error) {
            toast.error('Failed to add to cart')
          } finally {
            set({ loading: false })
          }
        },

        addToWishlist: async (productId) => {
          try {
            const { data } = await axios.get(`/pages/add_to_wishlist.php?id=${productId}`)
            if (data.success) {
              toast.success(data.message)
              // Update count from response if available
            }
          } catch (error) {
            toast.error('Failed to add to wishlist')
          }
        },

        // Update cart count manually (for removes etc.)
        setCartCount: (count) => set({ cartCount: count }),

        clearCart: async () => {
          try {
            window.location.href = '/pages/cart.php?clear=1'
          } catch (error) {
            console.error('Failed to clear cart')
          }
        }
      }),
      {
        name: 'cart-storage',
        partialize: (state) => ({ cartCount: state.cartCount })
      }
    )
  )
)

