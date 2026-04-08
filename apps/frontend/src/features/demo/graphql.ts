import gql from 'graphql-tag'

export const DEMO_PAGE = gql`
  query DemoPage {
    demoPage {
      message
      timestamp
    }
  }
`
