import { Routes, Route, Navigate, useEffect } from 'react-router-dom'
import { Container } from 'react-bootstrap'
import Navbar from './components/Navbar'
import Home from './pages/Home'
import Cart from './pages/Cart'
import Checkout from './pages/Checkout'
import OtpVerify from './pages/OtpVerify'
import OrderTracking from './pages/OrderTracking'
import { useCartStore } from './store/cartStore'

function AppContent() {
  const { fetchCartCount } = useCartStore()

  useEffect(() => {
    fetchCartCount()
  }, [fetchCartCount])

  return (
    <>
      <Navbar />
      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/cart" element={<Cart />} />
        <Route path="/checkout" element={<Checkout />} />
        <Route path="/otp-verify" element={<OtpVerify />} />
        <Route path="/tracking" element={<OrderTracking />} />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </>
  )
}

function App() {
  return (
    <Container fluid className="px-3 px-md-4 py-3 min-vh-100 bg-light">
      <AppContent />
    </Container>
  )
}

export default App

