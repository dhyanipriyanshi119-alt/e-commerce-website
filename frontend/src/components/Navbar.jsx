import { Navbar as BSNavbar, Nav, Container, Badge } from 'react-bootstrap'
import { ShoppingCart, Heart } from 'lucide-react'
import { Link } from 'react-router-dom'
import { useCartStore } from '../store/cartStore'

const NavbarComp = () => {
  const { cartCount, fetchCartCount } = useCartStore()

  return (
    <BSNavbar bg="white" expand="lg" className="shadow-sm mb-4 rounded-3">
      <Container>
        <Link to="/" className="navbar-brand fw-bold">
          Custom Shop
        </Link>
        
        <BSNavbar.Toggle aria-controls="basic-navbar-nav" />
        <BSNavbar.Collapse id="basic-navbar-nav">
          <Nav className="ms-auto">
            <Link to="/" className="nav-link">
              Home
            </Link>
            <Link to="/cart" className="nav-link position-relative">
              <ShoppingCart size={20} />
              {cartCount > 0 && (
                <Badge bg="danger" className="position-absolute top-0 start-100 translate-middle">
                  {cartCount}
                </Badge>
              )}
            </Link>
            <Link to="/wishlist" className="nav-link position-relative">
              <Heart size={20} fill="currentColor" />
            </Link>
          </Nav>
        </BSNavbar.Collapse>
      </Container>
    </BSNavbar>
  )
}

export default NavbarComp

